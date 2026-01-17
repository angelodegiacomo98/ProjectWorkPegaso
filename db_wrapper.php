<?php
class DatabaseWrapper {
    private $conn;
    
    public function __construct($pg_connection) {
        $this->conn = $pg_connection;
    }
    
    public function query($sql, $params = []) {
        $sql = $this->convertMySQLtoPostgreSQL($sql);
        
        if (empty($params)) {
            $result = pg_query($this->conn, $sql);
        } else {
            $result = pg_query_params($this->conn, $sql, $params);
        }
        
        if (!$result) {
            return false;
        }
        
        return new ResultWrapper($result);
    }
    
    public function prepare($sql) {
        return new PreparedStatement($this->conn, $sql);
    }
    
    private function convertMySQLtoPostgreSQL($sql) {
        $sql = str_replace('`', '"', $sql);
        $sql = preg_replace('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $sql);
        return $sql;
    }
    
    public function real_escape_string($string) {
        return pg_escape_string($this->conn, $string);
    }
    
    public function __get($name) {
        if ($name === 'connect_error') {
            return pg_last_error($this->conn);
        }
        return null;
    }
}

class PreparedStatement {
    private $conn;
    private $sql;
    private $paramCount;
    private $boundParams = [];
    private $lastResult = null;
    
    public function __construct($pg_connection, $sql) {
        $this->conn = $pg_connection;
        $sql = str_replace('`', '"', $sql);
        $sql = preg_replace('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $sql);
        
        $paramCount = 0;
        $this->sql = preg_replace_callback('/\?/', function($match) use (&$paramCount) {
            $paramCount++;
            return '$' . $paramCount;
        }, $sql);
        $this->paramCount = $paramCount;
    }
    
    public function bind_param($types, &...$vars) {
        $this->boundParams = [];
        foreach ($vars as $var) {
            $this->boundParams[] = $var;
        }
        return true;
    }
    
    public function execute($params = null) {
        if ($params === null) {
            $params = $this->boundParams;
        }
        
        $result = pg_query_params($this->conn, $this->sql, $params);
        if (!$result) {
            $this->lastResult = false;
            return false;
        }
        $this->lastResult = new ResultWrapper($result);
        return $this->lastResult;
    }
    
    public function get_result() {
        return $this->lastResult;
    }
    
    public function free_result() {
        $this->lastResult = null;
    }
}

class ResultWrapper {
    private $result;
    public $num_rows;
    
    public function __construct($pg_result) {
        $this->result = $pg_result;
        $this->num_rows = pg_num_rows($pg_result);
    }
    
    public function fetch_assoc() {
        return pg_fetch_assoc($this->result);
    }
    
    public function fetch_array($type = PGSQL_BOTH) {
        return pg_fetch_array($this->result, null, $type);
    }
}
