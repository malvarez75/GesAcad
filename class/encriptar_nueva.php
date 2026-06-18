<?php
class encriptar
{
	function openCypher ($action='encrypt',$string=false)
	{
	    $action = trim($action);
	    $output = false;

	    $myKey = 'D5Roi9.asTabcdefghijklmnob';//'D5Roi9.asT';
	    $myIV = 'A)2!u467a^i9.asT';//'A)2!u467a^';
	    $encrypt_method = 'AES-256-CBC';

	    $secret_key = hash('sha256',$myKey);
	    $secret_iv = substr(hash('sha256',$myIV),0,16);

	    if ( $action && ($action == 'encrypt' || $action == 'decrypt') && $string )
	    {
	        $string = trim(strval($string));

	        if ( $action == 'encrypt' )
	        {
	            $output = openssl_encrypt($string, $encrypt_method, $secret_key, 0, $secret_iv);
	            $output = base64_encode($output);
	        };

	        if ( $action == 'decrypt' )
	        {
	            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $secret_key, 0, $secret_iv);
	        };
	    };

	    return $output;
	}
	 
	public function encrypt($value)
	{
		if(!$value){return false;}
		$myText_encrypted = $this->openCypher('encrypt',$value);
		return trim($myText_encrypted);
	}
	 
	public function decrypt($value)
	{
		if(!$value){return false;}
		$myText_decrypted = $this->openCypher('decrypt',$value);
		return trim($myText_decrypted);
	}
	
	
}
?>