<?php 

require_once 'classes/product.php';
require_once 'classes/helpers/Str.php';
require_once 'classes/helpers/Session.php';
require_once 'classes/helpers/Request.php';
require_once 'classes/helpers/\Img.php';
require_once 'classes\validation\validator.php';
require_once 'classes\Admin.php';

use shop\classes\{
product,
// helpers\Str,
helpers\Session,
helpers\Request,
Validation\Validator,
Admin

};
$session=new Session();
$request=new Request();
// $str=new Str();
$product=new product();
 

$validator = new Validator();

$admin= new Admin();