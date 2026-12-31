<?php
function action_accueil():void {
    echo "action accueil";
}

function action_liste():void {
    echo "action liste";
}

function action_detail(int $id):void {
    echo "action détail" . $id;
}

function action_formulaire():void {
    echo "action formulaire";
}

function action_enregistrer():void{
    echo "action enregistrer";
}

function action_retour(int $id):void{
    echo "action retour" . $id;
}