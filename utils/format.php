<?php
function formater_prix($prix) {
    return number_format($prix, 0, '.', ' ') . ' FCFA';
}
