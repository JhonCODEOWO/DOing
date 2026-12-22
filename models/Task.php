<?php

namespace Models;

use Core\ActiveRecord;

class Task extends ActiveRecord {
    protected static array $columns = ['name', 'done', 'projectId'];
    protected static string $table = 'tasks';

    public int|null $id = null;
    public string|null $name = null;
    public string|null $done = null;
    public int|null $projectId = null;
}