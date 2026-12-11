#!/usr/bin/env bash
set -euo pipefail

source /etc/profile.d/oracle_env.sh
LOG_FILE="/var/log/collab-framework/authorship_sync_$(date +%Y%m%d).log"

sqlplus -s "${ORACLE_USER}/${ORACLE_PASS}@${ORACLE_CONN}" <<EOF >> "$LOG_FILE"
SET SERVEROUTPUT ON
DECLARE
    v_count NUMBER;
BEGIN
    pkg_collab_mgmt.evaluate_authorship_qualification(12, v_count);
    DBMS_OUTPUT.PUT_LINE('Nightly Sync Complete. Newly Qualified Authors: ' || v_count);
END;
/
EXIT;
