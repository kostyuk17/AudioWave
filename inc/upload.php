<?php
function upload_product_image(array $file): ?string {
  if(($file['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
  if($file['error']!==UPLOAD_ERR_OK) throw new RuntimeException('Помилка завантаження файлу.');
  if($file['size']>4*1024*1024) throw new RuntimeException('Файл більше 4 МБ.');
  $finfo=new finfo(FILEINFO_MIME_TYPE);
  $mime=$finfo->file($file['tmp_name']);
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  if(!isset($allowed[$mime])) throw new RuntimeException('Дозволені лише JPG/PNG/WEBP.');
  $ext=$allowed[$mime];
  $name=bin2hex(random_bytes(8)).'.'.$ext;
  $dir=__DIR__.'/../assets/img/products/';
  if(!is_dir($dir)) mkdir($dir,0775,true);
  $dest=$dir.$name;
  if(function_exists('imagecreatefromstring')){
    $img=@imagecreatefromstring(file_get_contents($file['tmp_name']));
    if($img){
      $w=imagesx($img);$h=imagesy($img);$max=800;
      if($w>$max||$h>$max){
        $r=$w>$h?$max/$w:$max/$h;$nw=(int)($w*$r);$nh=(int)($h*$r);
        $new=imagecreatetruecolor($nw,$nh);
        imagealphablending($new,false);imagesavealpha($new,true);
        imagecopyresampled($new,$img,0,0,0,0,$nw,$nh,$w,$h);
        if($ext==='jpg') imagejpeg($new,$dest,85);
        elseif($ext==='png') imagepng($new,$dest,8);
        else imagewebp($new,$dest,85);
        imagedestroy($new);imagedestroy($img);
        return $name;
      }
      imagedestroy($img);
    }
  }
  if(!move_uploaded_file($file['tmp_name'],$dest)) throw new RuntimeException('Не вдалося зберегти файл.');
  return $name;
}
