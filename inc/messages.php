<?php 
if ($session->has('success')){
    echo'<div class="alert alert-success ">'.$session->get('success').'</div>';
    $session->remove('success');
}

if ($session->has('errors')){
    foreach ($session->get('errors') as $error){
        echo'<div class="alert alert-danger ">'.$error.'</div>';
    }
$session->remove('errors');
    
}