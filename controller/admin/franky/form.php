<?php
use Developer\Form\frankyForm;
use Developer\model\ORGANOS;
use Developer\entity\organosEntity;
use Franky\Filesystem\File;
use Franky\Haxor\Tokenizer;

$Tokenizer = new Tokenizer();
$id         = $Tokenizer->decode($MyRequest->getRequest('id'));
$callback	= $MyRequest->getRequest('callback');

$data = $MyFlashMessage->getResponse();
$adminForm = new frankyForm("frmfranky");
$modulo_bd = array();
$version = getCoreConfig("base/debug/cacheversion");

$OrganosCorporales  = new ORGANOS();
$organosEntity  = new organosEntity();
$title = "Alta";
if(!empty($id))
{
    $title = "Editar";
    $organosEntity->setId($id);
        $result	 = $OrganosCorporales->getData($organosEntity->getArrayCopy());

        $data = $OrganosCorporales->getRows();

        $data["css[]"]        = json_decode($data["css"],true);
        $data["js[]"]         = json_decode($data["js"],true);
        $data["jquery[]"]     = json_decode($data["jquery"],true);
        $data["ajax[]"]       = json_decode($data["ajax"],true);
        $data["id"] = $Tokenizer->token('dev-pages',$data["id"]);
        $adminForm->addId();
}

$File = new File;

$jquery_files = array();
$files = $File->getFiles(PROJECT_DIR."/public/jquery/","dir");

if(count($files) > 0)
{
    foreach($files as $file)
    {
        if(!in_array($file,array("menu-movil")))
        {
            $jquery_files[$file] = $file;
        }
    }
}


$ajax_files = array();
$modulos = getModulos();
$js_excluir = array("admin.js","front.js");
$js_files = array();
foreach($modulos as $modulo)
{
    $js_excluir[] = $modulo.".js";
    $files = $File->getFiles(PROJECT_DIR."/public/static/$version/$modulo/web/js/","file");

    if(count($files) > 0)
    {
        foreach($files as $file)
        {
            if(!in_array($file,$js_excluir))
            {
                if(preg_match('/ajax\./',$file))
                {
                    $ajax_files["$modulo/".$file] = "$modulo/".$file;
                }
                else{
                    $js_files[$file] = $file;
                }
            }
            
        }
    }

   
}


$css_files = array();


$files = $File->getFiles(PROJECT_DIR."/public/static/$version/".$MyConfigure->getPathSite()."/web/css/","file");
if(count($files) > 0)
{
    foreach($files as $file)
    {
        $css_files[$file] = $file;
    }
}

  
$_modulos = array();
foreach ($modulos as $m)
{
    $_modulos[$m] = $m;
}



$adminForm->setOptionsInput("modulo", $_modulos);
$adminForm->setOptionsInput("js[]", $js_files);
$adminForm->setOptionsInput("jquery[]", $jquery_files);
$adminForm->setOptionsInput("ajax[]", $ajax_files);
$adminForm->setOptionsInput("css[]", $css_files);
$adminForm->setData($data);
$adminForm->setAtributoInput("callback","value", urldecode($callback));
$title_form = "$title pagina";

?>
