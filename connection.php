<?php
require_once('db_wrapper.php');
require_once(__DIR__ . '/includes/date_helper.php');

$host = getenv('PGHOST');
$port = getenv('PGPORT');
$dbname = getenv('PGDATABASE');
$username = getenv('PGUSER');
$password = getenv('PGPASSWORD');

$pg_conn = pg_connect("host=$host port=$port dbname=$dbname user=$username password=$password");

if (!$pg_conn) {
    die("Failed to connect to database");
}

$database = new DatabaseWrapper($pg_conn);
