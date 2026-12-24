s|\$lock = \$filesystem->acquire_object_lock\(\$object->contenthash\);|\$lock = \$filesystem->acquire_object_lock(\$object->contenthash) ?: \$filesystem->acquire_object_lock('none');|;
