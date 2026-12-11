<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

$conn = getOracleConnection();
$action = $_GET['action'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'];

function execOrFail($stmt, $conn) {
    if (!@oci_execute($stmt)) {
        $e = oci_error($stmt) ?: oci_error($conn);
        http_response_code(400);
        echo json_encode(['error' => $e['message'] ?? 'Oracle execution failed']);
        oci_close($conn);
        exit;
    }
}

if ($method === 'GET' && $action === 'dashboard') {
    $stmtMembers = oci_parse($conn, "SELECT member_id, full_name, email, institute, status, service_months, author_qualified, TO_CHAR(joined_date, 'YYYY-MM-DD') AS joined_date FROM collab_members ORDER BY full_name");
    execOrFail($stmtMembers, $conn);
    oci_fetch_all($stmtMembers, $members, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

    $stmtDocs = oci_parse($conn, "SELECT d.doc_id, d.doc_code, d.title, d.doc_category, d.lifecycle_stage, d.storage_unix_path, d.abstract_text, d.lead_author_id, TO_CHAR(d.updated_at, 'YYYY-MM-DD HH24:MI') AS updated_at, m.full_name AS lead_author
                                  FROM research_documents d
                                  JOIN collab_members m ON d.lead_author_id = m.member_id
                                  ORDER BY d.updated_at DESC");
    execOrFail($stmtDocs, $conn);
    $docs = [];
    while ($row = oci_fetch_array($stmtDocs, OCI_ASSOC + OCI_RETURN_LOBS + OCI_RETURN_NULLS)) {
        $docs[] = $row;
    }

    $stmtGov = oci_parse($conn, "SELECT g.record_id, g.member_id, g.record_type, g.title_or_event, g.status, TO_CHAR(g.assigned_date, 'YYYY-MM-DD') AS assigned_date, m.full_name
                                 FROM governance_records g
                                 JOIN collab_members m ON g.member_id = m.member_id
                                 ORDER BY g.assigned_date DESC");
    execOrFail($stmtGov, $conn);
    oci_fetch_all($stmtGov, $governance, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

    echo json_encode([
        'members' => $members,
        'documents' => $docs,
        'governance' => $governance
    ]);

} elseif ($method === 'POST' && $action === 'create_member') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = "BEGIN pkg_collab_mgmt.create_member(:full_name, :email, :institute, :service_months, :member_id); END;";
    $stmt = oci_parse($conn, $sql);

    $fullName = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $institute = trim($input['institute'] ?? '');
    $serviceMonths = (int)($input['service_months'] ?? 0);
    $memberId = 0;

    oci_bind_by_name($stmt, ':full_name', $fullName, 150);
    oci_bind_by_name($stmt, ':email', $email, 150);
    oci_bind_by_name($stmt, ':institute', $institute, 150);
    oci_bind_by_name($stmt, ':service_months', $serviceMonths);
    oci_bind_by_name($stmt, ':member_id', $memberId, 32);
    execOrFail($stmt, $conn);

    echo json_encode(['message' => "Member '$fullName' created (ID: $memberId).", 'member_id' => $memberId]);

} elseif ($method === 'POST' && $action === 'create_document') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = "BEGIN pkg_collab_mgmt.create_document(:doc_code, :title, :doc_category, :storage_unix_path, :abstract_text, :lead_author_id, :doc_id); END;";
    $stmt = oci_parse($conn, $sql);

    $docCode = trim($input['doc_code'] ?? '');
    $title = trim($input['title'] ?? '');
    $docCategory = $input['doc_category'] ?? 'ANALYSIS_NOTE';
    $unixPath = trim($input['storage_unix_path'] ?? '/var/data/collab_analysis_docs/' . $docCode . '.pdf');
    $abstractText = $input['abstract_text'] ?? '';
    $leadAuthorId = (int)($input['lead_author_id'] ?? 0);
    $docId = 0;

    oci_bind_by_name($stmt, ':doc_code', $docCode, 50);
    oci_bind_by_name($stmt, ':title', $title, 300);
    oci_bind_by_name($stmt, ':doc_category', $docCategory, 30);
    oci_bind_by_name($stmt, ':storage_unix_path', $unixPath, 500);
    oci_bind_by_name($stmt, ':abstract_text', $abstractText);
    oci_bind_by_name($stmt, ':lead_author_id', $leadAuthorId);
    oci_bind_by_name($stmt, ':doc_id', $docId, 32);
    execOrFail($stmt, $conn);

    echo json_encode(['message' => "Document '$docCode' created (ID: $docId).", 'doc_id' => $docId]);

} elseif ($method === 'POST' && $action === 'update_document') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = "BEGIN pkg_collab_mgmt.update_document(:doc_id, :title, :doc_category, :lifecycle_stage, :storage_unix_path, :abstract_text, :lead_author_id, :status_msg); END;";
    $stmt = oci_parse($conn, $sql);

    $docId = (int)$input['doc_id'];
    $title = trim($input['title'] ?? '');
    $docCategory = $input['doc_category'] ?? 'ANALYSIS_NOTE';
    $stage = $input['lifecycle_stage'] ?? 'DRAFT';
    $unixPath = trim($input['storage_unix_path'] ?? '');
    $abstractText = $input['abstract_text'] ?? '';
    $leadAuthorId = (int)($input['lead_author_id'] ?? 0);
    $statusMsg = '';

    oci_bind_by_name($stmt, ':doc_id', $docId);
    oci_bind_by_name($stmt, ':title', $title, 300);
    oci_bind_by_name($stmt, ':doc_category', $docCategory, 30);
    oci_bind_by_name($stmt, ':lifecycle_stage', $stage, 40);
    oci_bind_by_name($stmt, ':storage_unix_path', $unixPath, 500);
    oci_bind_by_name($stmt, ':abstract_text', $abstractText);
    oci_bind_by_name($stmt, ':lead_author_id', $leadAuthorId);
    oci_bind_by_name($stmt, ':status_msg', $statusMsg, 200);
    execOrFail($stmt, $conn);

    echo json_encode(['message' => $statusMsg]);

} elseif ($method === 'POST' && $action === 'run_qualification') {
    $sql = "BEGIN pkg_collab_mgmt.evaluate_authorship_qualification(:min_months, :updated_count); END;";
    $stmt = oci_parse($conn, $sql);
    $minMonths = 12;
    $updatedCount = 0;

    oci_bind_by_name($stmt, ':min_months', $minMonths, 32);
    oci_bind_by_name($stmt, ':updated_count', $updatedCount, 32);
    execOrFail($stmt, $conn);

    echo json_encode(['message' => "Authorship evaluation complete. Newly qualified members: $updatedCount"]);

} elseif ($method === 'POST' && $action === 'advance_doc') {
    $input = json_decode(file_get_contents('php://input'), true);
    $sql = "BEGIN pkg_collab_mgmt.update_document_stage(:doc_id, :new_stage, :status_msg); END;";
    $stmt = oci_parse($conn, $sql);

    $docId = (int)$input['doc_id'];
    $newStage = $input['new_stage'];
    $statusMsg = '';

    oci_bind_by_name($stmt, ':doc_id', $docId);
    oci_bind_by_name($stmt, ':new_stage', $newStage, 40);
    oci_bind_by_name($stmt, ':status_msg', $statusMsg, 200);
    execOrFail($stmt, $conn);

    echo json_encode(['message' => $statusMsg]);
}

oci_close($conn);
