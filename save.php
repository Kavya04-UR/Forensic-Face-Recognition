<?php

if(isset($_POST['image'])){

    $data = $_POST['image'];

    // remove base64 header
    $data = str_replace('data:image/png;base64,', '', $data);
    $data = str_replace(' ', '+', $data);

    $imageData = base64_decode($data);

    // create folder if not exists
    if(!file_exists('saved_sketches')){
        mkdir('saved_sketches', 0777, true);
    }

    $file = 'saved_sketches/sketch_' . time() . '.png';

    if(file_put_contents($file, $imageData)){
        echo "success";
    } else {
        echo "failed to save file";
    }

} else {
    echo "no image received";
}

?>