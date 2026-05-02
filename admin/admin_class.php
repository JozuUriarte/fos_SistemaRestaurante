<?php
session_start();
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
		$username = $this->db->real_escape_string($username ?? '');
		$password = $this->db->real_escape_string($password ?? '');
		$qry = $this->db->query("SELECT * FROM users where username = '".$username."' and password = '".$password."' ");
		if($qry && $qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
				return 1;
		}else{
			return 3;
		}
	}
	function login2(){
		extract($_POST);
		$email = $this->db->real_escape_string($email ?? '');
		$password_hash = md5($password ?? '');
		$qry = $this->db->query("SELECT * FROM user_info where email = '".$email."' and password = '".$password_hash."' ");
		if($qry && $qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
			$ip = isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);
			$ip = $this->db->real_escape_string($ip);
			$this->db->query("UPDATE cart set user_id = '".$_SESSION['login_user_id']."' where client_ip ='$ip' ");
				return 1;
		}else{
			return 3;
		}
	}
	function logout(){
		$_SESSION = array();
		session_destroy();
		header("location:login.php");
	}
	function logout2(){
		$_SESSION = array();
		session_destroy();
		header("location:../index.php");
	}

	function save_user(){
		extract($_POST);
		$name = $this->db->real_escape_string($name ?? '');
		$username = $this->db->real_escape_string($username ?? '');
		$password = $this->db->real_escape_string($password ?? '');
		$type = $this->db->real_escape_string($type ?? '');
		$data = " name = '$name' ";
		$data .= ", username = '$username' ";
		$data .= ", password = '$password' ";
		$data .= ", type = '$type' ";
		if(empty($id)){
			$save = $this->db->query("INSERT INTO users set ".$data);
		}else{
			$save = $this->db->query("UPDATE users set ".$data." where id = ".(int)$id);
		}
		if($save){
			return 1;
		}
	}
	function signup(){
		extract($_POST);
		$first_name = $this->db->real_escape_string($first_name ?? '');
		$last_name   = $this->db->real_escape_string($last_name ?? '');
		$mobile      = $this->db->real_escape_string($mobile ?? '');
		$address     = $this->db->real_escape_string($address ?? '');
		$email       = $this->db->real_escape_string($email ?? '');
		$data = " first_name = '$first_name' ";
		$data .= ", last_name = '$last_name' ";
		$data .= ", mobile = '$mobile' ";
		$data .= ", address = '$address' ";
		$data .= ", email = '$email' ";
		$data .= ", password = '".md5($password ?? '')."' ";
		$chk = $this->db->query("SELECT * FROM user_info where email = '$email' ")->num_rows;
		if($chk > 0){
			return 2;
		}
			$save = $this->db->query("INSERT INTO user_info set ".$data);
		if($save){
			$login = $this->login2();
			return 1;
		}
	}

	function save_settings(){
		extract($_POST);
		$name    = $this->db->real_escape_string($name ?? '');
		$email   = $this->db->real_escape_string($email ?? '');
		$contact = $this->db->real_escape_string($contact ?? '');
		$about   = $this->db->real_escape_string(htmlentities(str_replace("'","&#x2019;", $about ?? '')));
		$data = " name = '$name' ";
		$data .= ", email = '$email' ";
		$data .= ", contact = '$contact' ";
		$data .= ", about_content = '$about' ";
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
					$move = move_uploaded_file($_FILES['img']['tmp_name'],'../assets/img/'. $fname);
				$data .= ", cover_img = '$fname' ";

		}
		
		$chk = $this->db->query("SELECT * FROM system_settings");
		if($chk && $chk->num_rows > 0){
			$save = $this->db->query("UPDATE system_settings set ".$data." where id =".$chk->fetch_array()['id']);
		}else{
			$save = $this->db->query("INSERT INTO system_settings set ".$data);
		}
		if($save){
			$query = $this->db->query("SELECT * FROM system_settings limit 1")->fetch_array();
			foreach ($query as $key => $value) {
				if(!is_numeric($key))
					$_SESSION['setting_'.$key] = $value;
			}
				return 1;
				}
	}

	
	function save_category(){
		extract($_POST);
		$name = $this->db->real_escape_string($name ?? '');
		$data = " name = '$name' ";
		if(empty($id)){
			$save = $this->db->query("INSERT INTO category_list set ".$data);
		}else{
			$save = $this->db->query("UPDATE category_list set ".$data." where id=".(int)$id);
		}
		if($save)
			return 1;
	}
	function delete_category(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM category_list where id = ".(int)$id);
		if($delete)
			return 1;
	}
	function save_menu(){
		extract($_POST);
		$name        = $this->db->real_escape_string($name ?? '');
		$price       = $this->db->real_escape_string($price ?? '');
		$category_id = $this->db->real_escape_string($category_id ?? '');
		$description = $this->db->real_escape_string($description ?? '');
		$data = " name = '$name' ";
		$data .= ", price = '$price' ";
		$data .= ", category_id = '$category_id' ";
		$data .= ", description = '$description' ";
		if(isset($status) && $status  == 'on')
		$data .= ", status = 1 ";
		else
		$data .= ", status = 0 ";

		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
					$move = move_uploaded_file($_FILES['img']['tmp_name'],'../assets/img/'. $fname);
				$data .= ", img_path = '$fname' ";

		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO product_list set ".$data);
		}else{
			$save = $this->db->query("UPDATE product_list set ".$data." where id=".(int)$id);
		}
		if($save)
			return 1;
	}

	function delete_menu(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM product_list where id = ".(int)$id);
		if($delete)
			return 1;
	}
	function delete_cart(){
		extract($_GET);
		$delete = $this->db->query("DELETE FROM cart where id = ".(int)$id);
		if($delete)
			header('location:'.$_SERVER['HTTP_REFERER']);
	}
/*borrar ordenes(pedidos)*/
	function delete_orders(){
		extract($_GET);
		$delete = $this->db->query("DELETE FROM orders where id = ".(int)$id);
		if($delete)
			header('location:'.$_SERVER['HTTP_REFERER']);
	}

	function add_to_cart(){
		extract($_POST);
		$pid = (int)($pid ?? 0);
		$qty = isset($qty) ? (int)$qty : 1;
		$data = " product_id = $pid ";	
		$data .= ", qty = $qty ";	
		if(isset($_SESSION['login_user_id'])){
			$data .= ", user_id = '".(int)$_SESSION['login_user_id']."' ";	
		}else{
			$ip = isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);
			$ip = $this->db->real_escape_string($ip);
			$data .= ", client_ip = '".$ip."' ";	

		}
		$save = $this->db->query("INSERT INTO cart set ".$data);
		if($save)
			return 1;
	}
	function get_cart_count(){
		if(isset($_SESSION['login_user_id'])){
			$where =" where user_id = '".(int)$_SESSION['login_user_id']."'  ";
		}
		else{
			$ip = isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);
			$ip = $this->db->real_escape_string($ip);
			$where =" where client_ip = '$ip'  ";
		}
		$get = $this->db->query("SELECT sum(qty) as cart FROM cart ".$where);
		if($get && $get->num_rows > 0){
			$val = $get->fetch_array()['cart'];
			return $val !== null ? $val : '0';
		}else{
			return '0';
		}
	}

	function update_cart_qty(){
		extract($_POST);
		$qty = (int)($qty ?? 1);
		$id  = (int)($id ?? 0);
		$save = $this->db->query("UPDATE cart set qty = $qty where id = $id");
		if($save)
		return 1;	
	}

	function save_order(){
		extract($_POST);
		$first_name = $this->db->real_escape_string($first_name ?? '');
		$last_name  = $this->db->real_escape_string($last_name ?? '');
		$address    = $this->db->real_escape_string($address ?? '');
		$mobile     = $this->db->real_escape_string($mobile ?? '');
		$email      = $this->db->real_escape_string($email ?? '');
		$data = " name = '".$first_name." ".$last_name."' ";
		$data .= ", address = '$address' ";
		$data .= ", mobile = '$mobile' ";
		$data .= ", email = '$email' ";
		$save = $this->db->query("INSERT INTO orders set ".$data);
		if($save){
			$oid = $this->db->insert_id;
			$user_id = (int)$_SESSION['login_user_id'];
			$qry = $this->db->query("SELECT * FROM cart where user_id =".$user_id);
			while($row= $qry->fetch_assoc()){

					$d = " order_id = '$oid' ";
					$d .= ", product_id = '".$row['product_id']."' ";
					$d .= ", qty = '".$row['qty']."' ";
					$save2=$this->db->query("INSERT INTO order_list set ".$d);
					if($save2){
						$this->db->query("DELETE FROM cart where id= ".$row['id']);
					}
			}
			return 1;
		}
	}
function confirm_order(){
	extract($_POST);
		$save = $this->db->query("UPDATE orders set status = 1 where id= ".(int)$id);
		if($save)
			return 1;
}

}
