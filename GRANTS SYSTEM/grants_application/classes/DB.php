<?php

class DB {

    private static $_instance = null;
    private $_pdo,
            $_query,
            $_error = false,
            $_result,
            $_options,
            $_dropQuery,
            $_columnName,
            $_ipNumber = null,
            $_count = 0,
            $_ugxAmount,
            $_grade, $_comment, $_score, $_division;

    private function __construct() {
        try {
            $this->_pdo = new PDO('mysql:host=' . Config::get('mysql/host') . ';dbname=' . Config::get('mysql/db'), Config::get('mysql/username'), Config::get('mysql/password'));
        } catch (PDOException $exc) {
            die($exc->getMessage());
        }
    }

    public static function getInstance() {
        if (!isset(self::$_instance)) {
            self::$_instance = new DB();
        }
        return self::$_instance;
    }

    public function query($sql, $params = array()) {
        $this->_error = false;
        if ($this->_query = $this->_pdo->prepare($sql)) {
            $x = 1;
            if (count($params)) {
                foreach ($params as $param) {
                    $this->_query->bindValue($x, $param);
                    $x++;
                }
            }
            if ($this->_query->execute()) {
                //echo 'hshsh';
                $this->_result = $this->_query->fetchAll(PDO::FETCH_OBJ);
                $this->_count = $this->_query->rowCount();
            } else {
                print_r($this->_query->errorInfo());
                $this->_error = true;
            }
        }
        return $this;
    }

    public function action($action, $table, $where = array()) {
        if (count($where) == 3) {
            $operators = array('=', '>', '<', '>=', '<=');
            $field = $where[0];
            $operator = $where[1];
            $value = $where[2];

            if (in_array($operator, $operators)) {
                $sql = "{$action} FROM {$table} WHERE {$field} {$operator} ?";
                if (!$this->query($sql, array($value))->error()) {
                    return $this;
                }
            }
        }
        return false;
    }

    public function get($table, $where) {
        return $this->action("SELECT * ", $table, $where);
    }

    public function delete($table, $where) {
        return $this->action("DELETE ", $table, $where);
    }

    public function insert($table, $fields = array()) {
        if (count($fields)) {
            $keys = array_keys($fields);
            $values = '';
            $x = 1;
            foreach ($fields as $field) {
                $values .= "?";
                if ($x < count($fields)) {
                    $values .= ', ';
                }
                $x++;
            }
            // die($values);
            $sql = "INSERT INTO " . $table . " (`" . implode('`,`', $keys) . "` ) VALUES ({$values})";
            //echo $sql;
            if (!$this->query($sql, $fields)->error()) {
                return TRUE;
            }
        }
        return false;
    }

    public function update($table, $id, $fields, $updateWhere) {
        $set = '';
        $x = 1;
        foreach ($fields as $name => $value) {
            $set .= "{$name}= ?";
            if ($x < count($fields)) {
                $set .= ', ';
            }
            $x++;
        }
        //die($set);
        $sql = "UPDATE {$table} SET {$set} WHERE {$updateWhere}='$id'";
//        echo $sql;
        if (!$this->query($sql, $fields)->error()) {
            return TRUE;
        }
    }

    public function results() {
        return $this->_result;
    }

    public function first() {
        return $this->results();
    }

    public function error() {
        return $this->_error;
    }

    public function count() {
        return $this->_count;
    }

    // populating drop downs
    public function dropDowns($tableName, $id, $name) {
        $this->_options = "";
        $this->_dropQuery = $this->query("SELECT * FROM $tableName ORDER BY $name ASC");
        $this->_options .= "<option value=''>Select..</option>";
        if ($this->_dropQuery->count()) {
            foreach ($this->_dropQuery->results() as $result) {
                $this->_options .= "<option value='" . $result->{$id} . "'>" . $result->{$name} . "</option>";
            }
        }
        return $this->_options;
    }

    public function dropDownsubject($tableName, $id, $name) {
        $this->_options = "";
        $this->_dropQuery = $this->query("SELECT * FROM $tableName WHERE Level_Name='ALEVEL' ORDER BY $name ASC");
        $this->_options .= "<option value=''>Select..</option>";
        if ($this->_dropQuery->count()) {
            foreach ($this->_dropQuery->results() as $result) {
                $this->_options .= "<option value='" . $result->{$id} . "'>" . $result->{$name} . "</option>";
            }
        }
        return $this->_options;
    }

    // populating drop downs
    public function dropDowns2($tableName, $id, $name, $column, $idParent) {
        $this->_options = "";
        $this->_dropQuery = $this->query("SELECT * FROM $tableName WHERE $column=$idParent ORDER BY $name ASC");
        $this->_options .= "<option value=''>----SELECT----</option>";
        if ($this->_dropQuery->count()) {
            foreach ($this->_dropQuery->results() as $result) {
                $this->_options .= "<option value='" . $result->{$id} . "'>" . $result->{$name} . "</option>";
            }
        }
        return $this->_options;
    }

    //get field name
    public function getName($table, $id, $return, $idColumn) {
        $this->_query = $this->query("SELECT $idColumn,$return FROM $table where $idColumn='$id'");
        if ($this->_query->count()) {
            foreach ($this->_query->results() as $result) {
                $this->_columnName = $result->{$return};
            }
        } else {
            $this->_columnName = 'NA';
        }
        return $this->_columnName;
    }

    //checking data already exists in the database
    public function checkRows($sql) {
        $this->_query = $this->query($sql);
        if ($this->count() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    //function for converting for tracking orders
    public function countElements($sql) {
        $this->_columnName = 0;
        $this->_query = $this->query($sql);
        foreach ($this->_query->results() as $result) {
            $this->_columnName++;
        }
        return $this->_columnName;
    }

    public function querySample($sql) {
        $this->_error = false;
        if ($this->_query = $this->_pdo->prepare($sql)) {

            if ($this->_query->execute()) {
                $this->_result = $this->_query->fetchAll(PDO::FETCH_OBJ);
                $this->_count = $this->_query->rowCount();
            } else {
                //print sql error
                print_r($this->_query->errorInfo());
                $this->_error = true;
            }
        }
//          returns array
        return $this->_result;
    }

    /*
     * function for grading students and adding a comment
     */

    public function gradingScale($studentMark, $term, $class, $level, $year, $table_name) {
        $this->_grade = "";
        $this->_comment = "";
        $this->_score = "";
        $this->_query = $this->query("SELECT * FROM grading WHERE Year ='$year' AND Level='$level'");
        foreach ($this->_query->results() as $result) {
            if ($studentMark >= $result->Initial_Marks && $studentMark <= $result->Final_Marks):
                $this->_grade = $result->Grade;
                $this->_score = $result->Score;
            endif;
        }
        $this->_query = $this->query("SELECT * FROM $table_name WHERE Year ='$year' AND Class_Id=$class AND Term='$term'");
        foreach ($this->_query->results() as $result) {
            if ($studentMark >= $result->Initial && $studentMark <= $result->Final):
                $this->_comment = $result->Comment;
            endif;
        }
        return array($this->_grade, $this->_score, $this->_comment);
    }

    public function displayTableColumnValue($sql, $tbl_col_name) {
        $this->_columnName = "";
        $this->_query = $this->query($sql);
        foreach ($this->_query->results() as $result) {
            $this->_columnName = $result->$tbl_col_name;
        }
        return $this->_columnName;
    }

    

   
  

//inserting into logs table
    public function logs($string) {

        $sql = "INSERT INTO logs (Log) VALUES ('$string')";
        $this->query($sql);
    }

   

    //function for converting for tracking income or expenditure
    public function calculateSum($sql, $columnResult) {
        $this->_columnName = 0;
        $this->_query = $this->query($sql);
        foreach ($this->_query->results() as $result) {
            $this->_columnName += ($result->$columnResult);
        }
        return $this->_columnName;
    }
	function backup_database($tables) {
        $compression = FALSE;
        $dst_dir = 'backup_files';
        $DBH = $this->_pdo;
        $db_name = Config::get('mysql/db');
        //$backup_file = "backup_files/" . $db_name . "_backup_" . date("d-m-Y") . '.sql';
        if (is_null($DBH) || $DBH === FALSE) {
            echo'Error';
            //die('ERROR');
        }
        $DBH->setAttribute(PDO::ATTR_ORACLE_NULLS, PDO::NULL_NATURAL);
        $fileName = 'molgpac_system_backup_' . date('d-m-Y');
//create/open files
        if ($compression) {
            $fileName .= '.sql.gz';
            $zp = gzopen($dst_dir . '/' . $fileName, "a9");
        } else {
            $fileName .= '.sql';
            $handle = fopen($dst_dir . '/' . $fileName, 'a+');
        }
//array of all database field types which just take numbers
        $numtypes = array('tinyint', 'smallint', 'mediumint', 'int', 'bigint', 'float', 'double', 'decimal', 'real');
//get all of the tables
        if (empty($tables) || $tables == '*') {
            $tables = array();
            $db_tables = $this->querySample('SHOW TABLES');
            $db_tb_name_concat = "Tables_in_" . $db_name;
            foreach ($db_tables AS $tbls) {
                //echo $tbls->$db_tb_name_concat.", ";
                $tables[] = $tbls->$db_tb_name_concat;
            }
        } else {
            $tables = is_array($tables) ? $tables : explode(',', $tables);
        }
//cycle through the table(s)
        foreach ($tables as $table) {
            $result = $DBH->query("SELECT * FROM $table");
            $num_fields = $result->columnCount();
            $num_rows = $result->rowCount();
            $return = "";
            //uncomment below if you want 'DROP TABLE IF EXISTS' displayed
            //$return.= 'DROP TABLE IF EXISTS `'.$table.'`;';
            //table structure
            $pstm2 = $DBH->query("SHOW CREATE TABLE $table");
            $row2 = $pstm2->fetch(PDO::FETCH_NUM);
            $ifnotexists = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $row2[1]);
            $return .= "\n\n" . $ifnotexists . ";\n\n";
            if ($compression) {
                gzwrite($zp, $return);
            } else {
                fwrite($handle, $return);
            }
            $return = "";
            //insert values
            if ($num_rows) {
                $return = 'INSERT INTO `' . "$table" . "` (";
                $pstm3 = $DBH->query("SHOW COLUMNS FROM $table");
                $count = 0;
                $type = array();
                while ($rows = $pstm3->fetch(PDO::FETCH_NUM)) {
                    if (stripos($rows[1], '(')) {
                        $type[$table][] = stristr($rows[1], '(', true);
                    } else {
                        $type[$table][] = $rows[1];
                    }
                    $return .= "`" . $rows[0] . "`";
                    $count++;
                    if ($count < ($pstm3->rowCount())) {
                        $return .= ", ";
                    }
                }
                $return .= ")" . ' VALUES';
                if ($compression) {
                    gzwrite($zp, $return);
                } else {
                    fwrite($handle, $return);
                }
                $return = "";
            }
            $count = 0;
            while ($row = $result->fetch(PDO::FETCH_NUM)) {
                $return = "\n(";
                for ($j = 0; $j < $num_fields; $j++) {
                    if (isset($row[$j])) {
                        //if number, take away "". else leave as string
                        if ((in_array($type[$table][$j], $numtypes)) && $row[$j] !== '') {
                            $return .= $row[$j];
                        } else {
                            $row[$j] = str_replace("'", "", $row[$j]);
                            $return .= $DBH->quote($row[$j]);
                        }
                    } else {
                        $return .= 'NULL';
                    }
                    if ($j < ($num_fields - 1)) {
                        $return .= ',';
                    }
                }
                $count++;
                if ($count < ($result->rowCount())) {
                    $return .= "),";
                } else {
                    $return .= ");";
                }
                if ($compression) {
                    gzwrite($zp, $return);
                } else {
                    fwrite($handle, $return);
                }
                $return = "";
            }
            $return = "\n\n-- ------------------------------------------------ \n\n";
            if ($compression) {
                gzwrite($zp, $return);
            } else {
                fwrite($handle, $return);
            }
            $return = "";
        }
        $error1 = $pstm2->errorInfo();
        $error2 = $pstm3->errorInfo();
        $error3 = $result->errorInfo();
        echo $error1[2];
        echo $error2[2];
        echo $error3[2];
        $fileSize = 0;
        if ($compression) {
            gzclose($zp);
            //$fileSize = filesize($dst_dir . '/' . $fileName);
        } else {
            fclose($handle);
            //$fileSize = filesize($dst_dir . '/' . $fileName);
        }
    }



}

?>