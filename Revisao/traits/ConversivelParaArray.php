<?php

trait ConversivelParaArray{

    /**
     * Retorna todos atributos como  um array
     * do tipo chave-valor
     * 
     * @return array<String, mixed>
     */

     public function paraArray(): array{
         return get_object_vars( $this );
     }
}