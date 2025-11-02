<?php use core\classes\Store; ?>
<div class="menu">
    <div class="nav">
        <div class="col-6 ">
           
        </div>
        <div class="col-6 p-3 text-end align-self-center">
            <?php if(Store::adminLogado()):?>

                <ul class="nav-">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButtonLight" data-bs-toggle="dropdown" aria-expanded="false">
                        <img class="imagem_usuario"  src="../../public/assets/images/sistema/admin_3.png" alt='' >
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButtonLight">
                        <li><a class="dropdown-item" href="##"><?= $_SESSION['admin_usuario'] ?></a></li>
                        <li><a class="dropdown-item" href="?a=admin_logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> &nbsp;&nbsp; Sair</a></li>
                    </ul>
                 </ul>
                
            <?php endif; ?>
        </div>
    </div>
</div>