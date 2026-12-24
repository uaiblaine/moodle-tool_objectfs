s|^            \$DB->delete_records_select\('tool_objectfs_objects', \$wheresql, \$params\);$|            \$DB->delete_records('tool_objectfs_objects', ['id' => \$object->id]);|m;
