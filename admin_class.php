<?php
session_start();
ini_set('display_errors', 1);

Class Action {
    private $db;

    public function __construct() {
        ob_start();
        include 'db_connect.php';
        $this->db = $conn;
    }
    
    function __destruct() {
        $this->db->close();
        ob_end_flush();
    }

    function login(){
        extract($_POST);
        // Added security against basic SQL injection on email
        $email = $this->db->real_escape_string($email);
        $qry = $this->db->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where email = '".$email."' and password = '".md5($password)."'  ");
        if($qry->num_rows > 0){
            foreach ($qry->fetch_array() as $key => $value) {
                if($key != 'password' && !is_numeric($key))
                    $_SESSION['login_'.$key] = $value;
            }
            return 1;
        }else{
            return 2;
        }
    }

    function logout(){
        session_destroy();
        foreach ($_SESSION as $key => $value) {
            unset($_SESSION[$key]);
        }
        header("location:login.php");
    }

    // login2() (Student login) removed because it is invalid for an Employee Task System.

    function save_user(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id','cpass','password')) && !is_numeric($k)){
                $v = $this->db->real_escape_string($v); // Security Fix
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }
        if(!empty($password)){
            $data .= ", password=md5('$password') ";
        }
        
        $email = $this->db->real_escape_string($email);
        $check = $this->db->query("SELECT * FROM users where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
        if($check > 0){
            return 2; // email already exists
        }
        
        if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
            $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
            $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
            if($move){
                $data .= ", avatar = '$fname' ";
            }
        }
        
        if(empty($id)){
            $save = $this->db->query("INSERT INTO users set $data");
        }else{
            $save = $this->db->query("UPDATE users set $data where id = $id");
        }

        if($save){
            return 1;
        }
    }

    function signup(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id','cpass')) && !is_numeric($k)){
                $v = $this->db->real_escape_string($v); // Security Fix
                if($k =='password'){
                    if(empty($v)) continue;
                    $v = md5($v);
                }
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }

        $email = $this->db->real_escape_string($email);
        $check = $this->db->query("SELECT * FROM users where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
        if($check > 0){
            return 2;
        }
        
        if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
            $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
            $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
            if($move){
                $data .= ", avatar = '$fname' ";
            }
        }
        
        if(empty($id)){
            $save = $this->db->query("INSERT INTO users set $data");
        }else{
            $save = $this->db->query("UPDATE users set $data where id = $id");
        }

        if($save){
            if(empty($id)) $id = $this->db->insert_id;
            
            foreach ($_POST as $key => $value) {
                if(!in_array($key, array('id','cpass','password')) && !is_numeric($key))
                    $_SESSION['login_'.$key] = $value;
            }
            $_SESSION['login_id'] = $id;
            if(isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
                $_SESSION['login_avatar'] = $fname;
            return 1;
        }
    }

    function update_user(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id','cpass','table','password')) && !is_numeric($k)){
                $v = $this->db->real_escape_string($v); // Security Fix
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }
        
        $email = $this->db->real_escape_string($email);
        $check = $this->db->query("SELECT * FROM users where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
        if($check > 0){
            return 2;
        }
        
        if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
            $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
            $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
            if($move){
                $data .= ", avatar = '$fname' ";
            }
        }
        
        if(!empty($password))
            $data .= " ,password=md5('$password') ";
            
        if(empty($id)){
            $save = $this->db->query("INSERT INTO users set $data");
        }else{
            $save = $this->db->query("UPDATE users set $data where id = $id");
        }

        if($save){
            foreach ($_POST as $key => $value) {
                if($key != 'password' && !is_numeric($key))
                    $_SESSION['login_'.$key] = $value;
            }
            if(isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
                    $_SESSION['login_avatar'] = $fname;
            return 1;
        }
    }

    function delete_user(){
        extract($_POST);
        $id = $this->db->real_escape_string($id);
        $delete = $this->db->query("DELETE FROM users where id = ".$id);
        if($delete) return 1;
    }

    function save_system_settings(){
        extract($_POST);
        $data = '';
        foreach($_POST as $k => $v){
            if(!is_numeric($k)){
                $v = $this->db->real_escape_string($v);
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }
        
        // BUG FIX: Added isset check
        if(isset($_FILES['cover']) && $_FILES['cover']['tmp_name'] != ''){
            $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['cover']['name'];
            $move = move_uploaded_file($_FILES['cover']['tmp_name'],'../assets/uploads/'. $fname);
            if($move){
                $data .= ", cover_img = '$fname' ";
            }
        }
        
        $chk = $this->db->query("SELECT * FROM system_settings");
        if($chk->num_rows > 0){
            $save = $this->db->query("UPDATE system_settings set $data where id =".$chk->fetch_array()['id']);
        }else{
            $save = $this->db->query("INSERT INTO system_settings set $data");
        }
        
        if($save){
            foreach($_POST as $k => $v){
                if(!is_numeric($k)){
                    $_SESSION['system'][$k] = $v;
                }
            }
            if(isset($_FILES['cover']) && $_FILES['cover']['tmp_name'] != ''){
                $_SESSION['system']['cover_img'] = $fname;
            }
            return 1;
        }
    }

    function save_image(){
        extract($_FILES['file']);
        if(!empty($tmp_name)){
            $fname = strtotime(date("Y-m-d H:i"))."_".(str_replace(" ","-",$name));
            $move = move_uploaded_file($tmp_name,'assets/uploads/'. $fname);
            $protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https'?'https':'http';
            $hostName = $_SERVER['HTTP_HOST'];
            $path =explode('/',$_SERVER['PHP_SELF']);
            $currentPath = '/'.$path[1]; 
            if($move){
                return $protocol.'://'.$hostName.$currentPath.'/assets/uploads/'.$fname;
            }
        }
    }

    function save_project(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
                $v = $this->db->real_escape_string($v); // Security Fix
                if($k == 'description')
                    $v = htmlentities(str_replace("'","&#x2019;",$v));
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }
        
        if(isset($user_ids)){
            // Imploding an array is safe for ids usually, but good to check
            $data .= ", user_ids='".implode(',',$user_ids)."' ";
        }
        
        if(empty($id)){
            $save = $this->db->query("INSERT INTO project_list set $data");
        }else{
            $save = $this->db->query("UPDATE project_list set $data where id = $id");
        }
        if($save){
            return 1;
        }
    }

    function delete_project(){
        extract($_POST);
        $id = $this->db->real_escape_string($id);
        $delete = $this->db->query("DELETE FROM project_list where id = $id");
        if($delete){
            return 1;
        }
    }

    function save_task(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id')) && !is_numeric($k)){
                $v = $this->db->real_escape_string($v); // Security Fix
                if($k == 'description')
                    $v = htmlentities(str_replace("'","&#x2019;",$v));
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }
        if(empty($id)){
            $save = $this->db->query("INSERT INTO task_list set $data");
        }else{
            $save = $this->db->query("UPDATE task_list set $data where id = $id");
        }
        if($save){
            return 1;
        }
    }

    function delete_task(){
        extract($_POST);
        $id = $this->db->real_escape_string($id);
        $delete = $this->db->query("DELETE FROM task_list where id = $id");
        if($delete){
            return 1;
        }
    }

    function save_progress(){
        extract($_POST);
        $data = " project_id = '{$project_id}' ";
        $data .= ", task_id = '{$task_id}' ";
        $data .= ", subject = '{$subject}' ";
        $data .= ", comment = '{$comment}' ";
        $data .= ", date = '{$date}' ";
        $data .= ", start_time = '{$start_time}' ";
        $data .= ", end_time = '{$end_time}' ";
        
        // Nayi productivity add hote hi notification ke liye unread mark hoga
        $data .= ", is_read = 0 "; 

        // Time automatically calculate ho raha hai
        $dur = abs(strtotime("2020-01-01 ".$end_time)) - abs(strtotime("2020-01-01 ".$start_time));
        $dur = $dur / (60 * 60);
        $data .= ", time_rendered = '{$dur}' ";

        // ================== FILE UPLOAD LOGIC ==================
        if(isset($_FILES['file_attachment']) && $_FILES['file_attachment']['tmp_name'] != ''){
            // File ka naam unique banane ke liye time attach kar diya
            $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['file_attachment']['name'];
            $move = move_uploaded_file($_FILES['file_attachment']['tmp_name'],'assets/uploads/'. $fname);
            if($move){
                $data .= ", file_attachment = '{$fname}' ";
            }
        }
        // =======================================================

        if(empty($id)){
            // Nayi entry ke liye user_id insert hogi
            $data .= ", user_id = '{$_SESSION['login_id']}' ";
            $save = $this->db->query("INSERT INTO user_productivity set $data");
        }else{
            // Edit karne par update hogi
            $save = $this->db->query("UPDATE user_productivity set $data where id = $id");
        }
        if($save){
            return 1;
        }
    }

    function delete_progress(){
        extract($_POST);
        $id = $this->db->real_escape_string($id);
        $delete = $this->db->query("DELETE FROM user_productivity where id = $id");
        if($delete){
            return 1;
        }
    }
    
    // Removed get_report() as it was fetching data from 'ticket_list' and 'pricing' 
    // which does not belong to the Employee Task Allotment system.

    // ================== CHAT SYSTEM LOGIC ==================
    function save_chat(){
        extract($_POST);
        $data = " project_id = '$project_id' ";
        $data .= ", user_id = '{$_SESSION['login_id']}' ";
        $data .= ", message = '$message' ";
        $save = $this->db->query("INSERT INTO project_chat set ".$data);
        if($save) return 1;
    }

    function load_chat(){
        extract($_POST);
        $chats = $this->db->query("SELECT c.*, concat(u.firstname,' ',u.lastname) as uname, u.avatar FROM project_chat c inner join users u on u.id = c.user_id where c.project_id = $project_id order by unix_timestamp(c.date_created) asc");
        $data = array();
        while($row = $chats->fetch_assoc()){
            $row['is_me'] = ($row['user_id'] == $_SESSION['login_id']) ? 1 : 0;
            $row['date_created'] = date("M d, h:i A", strtotime($row['date_created']));
            $data[] = $row;
        }
        return json_encode($data);
    }
    // =======================================================

    function save_attendance(){
        extract($_POST);
        $date = date('Y-m-d');
        $time = date('H:i:s');
        $user_id = $_SESSION['login_id'];

        if($type == 1){ // Time In
            $chk = $this->db->query("SELECT * FROM attendance where user_id = '$user_id' and date = '$date' ");
            if($chk->num_rows > 0){
                return 2; // Pehle hi Time In kar chuka hai
            }
            $save = $this->db->query("INSERT INTO attendance set user_id = '$user_id', date = '$date', time_in = '$time' ");
            if($save) return 1;
        }else{ // Time Out
            $save = $this->db->query("UPDATE attendance set time_out = '$time' where user_id = '$user_id' and date = '$date' ");
            if($save) return 1;
        }
    }

    // ================= GLOBAL NOTICE BOARD =================
    function save_notice(){
        extract($_POST);
        $this->db->query("TRUNCATE TABLE system_notices"); // Ek hi notice rakhenge jo update hoga
        $save = $this->db->query("INSERT INTO system_notices set notice_msg = '$notice_msg' ");
        if($save) return 1;
    }

    // ================= LEAVE SYSTEM =================
    function save_leave(){
        extract($_POST);
        $data = " user_id = '{$_SESSION['login_id']}' ";
        $data .= ", leave_type = '$leave_type' ";
        $data .= ", date_start = '$date_start' ";
        $data .= ", date_end = '$date_end' ";
        $data .= ", reason = '$reason' ";
        $save = $this->db->query("INSERT INTO leave_applications set $data");
        if($save) return 1;
    }

    function update_leave(){
        extract($_POST);
        $save = $this->db->query("UPDATE leave_applications set status = $status where id = $id");
        if($save) return 1;
    }
}
?>