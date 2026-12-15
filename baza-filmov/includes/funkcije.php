<?php
function preberiAdministratorje(){
    $pot = __DIR__ . '/../db/administratorji.txt';
    $vrste= file($pot, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $administratorji = [];

    foreach ($vrste as $vrsta) {
        $razdeljeno = explode('|', trim($vrsta),3);

        $administratorji[] = [
            'id' => (int) $razdeljeno[0],
            'username' => $razdeljeno[1],
            'password' => $razdeljeno[2],
        ];
    }
    return $administratorji;
}
function najdiAdministratorja($id){
    $administratorji = preberiAdministratorje();

    foreach ($administratorji as $administrator){
        if ($administrator['id'] == $id){
            return $administrator;
        }
    }
    return null;
}