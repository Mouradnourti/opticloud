<?php
/*
 * Small database layer on top of mysqli.
 * Every value goes through db_bind(): "?" placeholders are replaced by escaped,
 * quoted values (NULL, numbers and strings), so no query is built from raw input.
 * Compatible with PHP 5.2 / MySQL 5.0.
 */

class DbException extends Exception {}

function db()
{
    static $con = null;
    if ($con === null) {
        global $CONFIG;
        $con = @mysqli_connect($CONFIG['db_host'], $CONFIG['db_user'], $CONFIG['db_pass'], $CONFIG['db_name']);
        if (!$con) {
            throw new DbException('Connexion à la base « ' . $CONFIG['db_name'] . ' » impossible : ' . mysqli_connect_error());
        }
        mysqli_set_charset($con, 'utf8');
    }
    return $con;
}

function db_quote($v)
{
    if ($v === null) return 'NULL';
    if (is_bool($v)) return $v ? '1' : '0';
    if (is_int($v) || is_float($v)) return (string)$v;
    return "'" . mysqli_real_escape_string(db(), (string)$v) . "'";
}

function db_bind($sql, $params)
{
    if (!is_array($params)) $params = array($params);
    if (!$params) return $sql;
    $parts = explode('?', $sql);
    if (count($parts) - 1 != count($params)) {
        throw new DbException('Nombre de paramètres incorrect pour la requête.');
    }
    $out = $parts[0];
    $i = 0;
    foreach ($params as $p) {
        $out .= db_quote($p) . $parts[++$i];
    }
    return $out;
}

function db_query($sql, $params = array())
{
    $res = mysqli_query(db(), db_bind($sql, $params));
    if ($res === false) {
        throw new DbException('Erreur SQL : ' . mysqli_error(db()));
    }
    return $res;
}

function db_all($sql, $params = array())
{
    $res = db_query($sql, $params);
    $rows = array();
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    mysqli_free_result($res);
    return $rows;
}

function db_row($sql, $params = array())
{
    $rows = db_all($sql, $params);
    return $rows ? $rows[0] : null;
}

function db_value($sql, $params = array())
{
    $row = db_row($sql, $params);
    return $row ? reset($row) : null;
}

/** Runs an INSERT / UPDATE / DELETE and returns the number of affected rows. */
function db_exec($sql, $params = array())
{
    db_query($sql, $params);
    return mysqli_affected_rows(db());
}

function db_insert($sql, $params = array())
{
    db_query($sql, $params);
    return (int)mysqli_insert_id(db());
}

function db_begin()    { mysqli_autocommit(db(), false); }
function db_commit()   { mysqli_commit(db()); mysqli_autocommit(db(), true); }
function db_rollback() { mysqli_rollback(db()); mysqli_autocommit(db(), true); }
