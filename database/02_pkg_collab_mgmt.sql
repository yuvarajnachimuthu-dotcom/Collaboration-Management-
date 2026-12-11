CREATE OR REPLACE PACKAGE pkg_collab_mgmt AS
    PROCEDURE evaluate_authorship_qualification(
        p_min_months IN NUMBER DEFAULT 12,
        p_updated_count OUT NUMBER
    );
    PROCEDURE update_document_stage(
        p_doc_id IN NUMBER,
        p_new_stage IN VARCHAR2,
        p_status_msg OUT VARCHAR2
    );
    PROCEDURE create_member(
        p_full_name IN VARCHAR2,
        p_email IN VARCHAR2,
        p_institute IN VARCHAR2,
        p_service_months IN NUMBER,
        p_member_id OUT NUMBER
    );
    PROCEDURE create_document(
        p_doc_code IN VARCHAR2,
        p_title IN VARCHAR2,
        p_doc_category IN VARCHAR2,
        p_storage_unix_path IN VARCHAR2,
        p_abstract_text IN CLOB,
        p_lead_author_id IN NUMBER,
        p_doc_id OUT NUMBER
    );
    PROCEDURE update_document(
        p_doc_id IN NUMBER,
        p_title IN VARCHAR2,
        p_doc_category IN VARCHAR2,
        p_lifecycle_stage IN VARCHAR2,
        p_storage_unix_path IN VARCHAR2,
        p_abstract_text IN CLOB,
        p_lead_author_id IN NUMBER,
        p_status_msg OUT VARCHAR2
    );
END pkg_collab_mgmt;
/

CREATE OR REPLACE PACKAGE BODY pkg_collab_mgmt AS
    PROCEDURE evaluate_authorship_qualification(
        p_min_months IN NUMBER DEFAULT 12,
        p_updated_count OUT NUMBER
    ) IS
    BEGIN
        UPDATE collab_members
           SET author_qualified = 'Y'
         WHERE status = 'ACTIVE'
           AND service_months >= p_min_months
           AND author_qualified = 'N';

        p_updated_count := SQL%ROWCOUNT;
        COMMIT;
    EXCEPTION
        WHEN OTHERS THEN
            ROLLBACK;
            RAISE;
    END evaluate_authorship_qualification;

    PROCEDURE update_document_stage(
        p_doc_id IN NUMBER,
        p_new_stage IN VARCHAR2,
        p_status_msg OUT VARCHAR2
    ) IS
    BEGIN
        UPDATE research_documents
           SET lifecycle_stage = p_new_stage,
               updated_at = CURRENT_TIMESTAMP
         WHERE doc_id = p_doc_id;

        IF SQL%ROWCOUNT = 0 THEN
            p_status_msg := 'ERROR: Document ID not found.';
        ELSE
            COMMIT;
            p_status_msg := 'SUCCESS: Document transitioned to ' || p_new_stage;
        END IF;
    END update_document_stage;

    PROCEDURE create_member(
        p_full_name IN VARCHAR2,
        p_email IN VARCHAR2,
        p_institute IN VARCHAR2,
        p_service_months IN NUMBER,
        p_member_id OUT NUMBER
    ) IS
        v_qual CHAR(1) := CASE WHEN p_service_months >= 12 THEN 'Y' ELSE 'N' END;
    BEGIN
        INSERT INTO collab_members (full_name, email, institute, status, service_months, author_qualified)
        VALUES (p_full_name, p_email, p_institute, 'ACTIVE', p_service_months, v_qual)
        RETURNING member_id INTO p_member_id;
        COMMIT;
    EXCEPTION
        WHEN OTHERS THEN
            ROLLBACK;
            RAISE;
    END create_member;

    PROCEDURE create_document(
        p_doc_code IN VARCHAR2,
        p_title IN VARCHAR2,
        p_doc_category IN VARCHAR2,
        p_storage_unix_path IN VARCHAR2,
        p_abstract_text IN CLOB,
        p_lead_author_id IN NUMBER,
        p_doc_id OUT NUMBER
    ) IS
    BEGIN
        INSERT INTO research_documents (doc_code, title, doc_category, lifecycle_stage, storage_unix_path, abstract_text, lead_author_id)
        VALUES (p_doc_code, p_title, p_doc_category, 'DRAFT', p_storage_unix_path, p_abstract_text, p_lead_author_id)
        RETURNING doc_id INTO p_doc_id;
        COMMIT;
    EXCEPTION
        WHEN OTHERS THEN
            ROLLBACK;
            RAISE;
    END create_document;

    PROCEDURE update_document(
        p_doc_id IN NUMBER,
        p_title IN VARCHAR2,
        p_doc_category IN VARCHAR2,
        p_lifecycle_stage IN VARCHAR2,
        p_storage_unix_path IN VARCHAR2,
        p_abstract_text IN CLOB,
        p_lead_author_id IN NUMBER,
        p_status_msg OUT VARCHAR2
    ) IS
    BEGIN
        UPDATE research_documents
           SET title = p_title,
               doc_category = p_doc_category,
               lifecycle_stage = p_lifecycle_stage,
               storage_unix_path = p_storage_unix_path,
               abstract_text = p_abstract_text,
               lead_author_id = p_lead_author_id,
               updated_at = CURRENT_TIMESTAMP
         WHERE doc_id = p_doc_id;

        IF SQL%ROWCOUNT = 0 THEN
            p_status_msg := 'ERROR: Document ID not found.';
        ELSE
            COMMIT;
            p_status_msg := 'SUCCESS: Document updated and saved.';
        END IF;
    EXCEPTION
        WHEN OTHERS THEN
            ROLLBACK;
            RAISE;
    END update_document;
END pkg_collab_mgmt;
/
EXIT;
