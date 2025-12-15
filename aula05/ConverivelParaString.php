<?php

trait ConverivelParaString
{

    public function __toString(){
        return json_encode( get_object_vars($this) );
    }

}