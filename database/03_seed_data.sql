INSERT INTO collab_members (full_name, email, institute, status, service_months, author_qualified)
VALUES ('Dr. Elena Rostova', 'elena.r@cern-collab.org', 'ETH Zurich', 'ACTIVE', 18, 'N');

INSERT INTO collab_members (full_name, email, institute, status, service_months, author_qualified)
VALUES ('Dr. Arjun Mehta', 'arjun.m@tifr-collab.org', 'TIFR Mumbai', 'ACTIVE', 8, 'N');

INSERT INTO research_documents (doc_code, title, doc_category, lifecycle_stage, storage_unix_path, lead_author_id)
VALUES ('ANA-2026-001', 'Higgs Boson Decay Channel Precision Measurement', 'ANALYSIS_NOTE', 'INTERNAL_REVIEW', '/var/data/collab_analysis_docs/ANA-2026-001.pdf', 1);

INSERT INTO governance_records (member_id, record_type, title_or_event, status)
VALUES (1, 'COMMITTEE_APPT', 'Publication Board Chair (2026-2028)', 'APPROVED');

INSERT INTO governance_records (member_id, record_type, title_or_event, status)
VALUES (2, 'SPEAKER_NOMINATION', 'ICHEP 2026 Plenary Talk', 'PROPOSED');

COMMIT;
EXIT;
