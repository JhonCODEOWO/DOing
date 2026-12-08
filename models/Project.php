<?php

namespace Models;

use Core\ActiveRecord;

class Project extends ActiveRecord {
    protected static array $columns = ['id', 'title', 'description', 'url', 'owner'];
    protected static string $idName = 'id';
    protected static string $table = 'projects';

    public int|null $id = null;
    public string|null $title = null;
    public string|null $description = null;
    public string|null $url = null;
    public int|null $owner = null;
}