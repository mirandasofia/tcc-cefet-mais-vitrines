<?php

/**
 * Description of Loja
 *
 * @author Sofia
 */
class Loja {

    private $cnpj;
    private $endereco;
    private $telefone;
    

    public function CadastroLoja() {
        echo '<div class="input-field">
                <input type="text" class="validate campo-formulario" name="cnpj" required="required">
                <label for="first_name" class="active">CNPJ</label>
              </div>
              <div class="input-field">
                <input type="text" class="validate campo-formulario" name="endereco" required="required">
                <label for="first_name" class="active">Endereço</label>
              </div>
              <div class="input-field">
                <input type="text" class="validate campo-formulario" name="telefone" required="required">
                <label for="first_name" class="active">Telefone</label>
              </div>
            ';
    }

}
