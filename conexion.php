<?php

$host = "ep-long-wind-adj4l1o5-pooler.c-2.us-east-1.aws.neon.tech";
$port = "5432";
$dbname = "neondb";
$user = "neondb_owner";
$password = "npg_JLix9NfPuwq3";

$conn = pg_connect(
    "host=$host
    port=$port
    dbname=$dbname
    user=$user
    password=$password
    sslmode=require
    options='endpoint=ep-long-wind-adj4l1o5'"
);

if (!$conn) {
    die("Error de conexión con PostgreSQL");
}
?>
