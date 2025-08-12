<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marmitou</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-lg" style="background-color: #fefefe;">
        <div class="container-fluid">
            <img src="img/logonome.png" alt="Logo" width="180" height="180" class="d-inline-block align-text-top">
            <div class="monte">
                <h1> Monte sua marmita! </h1>
            </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li>
                        <a class="nav-link" href="#">
                            <img src="assets/icons/bag-fill.svg" alt="" width="30" height="30">
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="cadastro.php">
                            <img src="assets/icons/person-circle.svg" alt="" width="30" height="30">
                        </a>
                    </li> 
                </ul>
            </div>
        </div>
    </nav>

    <form action="pedido_finalizado.php" method="post">
        <div class="escolha">
            <p>(1/5) Escolha uma proteína:</p>
        </div>
        <div class="cards-container">
            <div class="card">
                <label>
                    <input type="radio" name="proteina" value="carne" required>
                    <img src="img/carne.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Filé grelhado de carne</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="proteina" value="frango" required>
                    <img src="img/frango.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Filé grelhado de frango</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="proteina" value="peixe" required>
                    <img src="img/peixe.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Filé de tilápia</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="proteina" value="porco" required>
                    <img src="img/porco.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Filé de porco assado</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="proteina" value="sem_proteina" required>
                    <img src="img/vazio.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Sem proteína ❌</p></div>
                </label>
            </div>
        </div>
        <br>
        <div class="escolha"><p>(2/5) Escolha a base do prato:</p></div>
        <div class="cards-container">
            <div class="card">
                <label>
                    <input type="radio" name="base" value="arroz" required>
                    <img src="img/arroz.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Arroz</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="base" value="arroz_integral" required>
                    <img src="img/arrozintegral.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Arroz integral</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="base" value="massa" required>
                    <img src="img/massa.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Massa</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="base" value="massa_integral" required>
                    <img src="img/massaintegral.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Massa integral</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="base" value="sem_base" required>
                    <img src="img/vazio.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Sem base ❌</p></div>
                </label>
            </div>
        </div>
        <br>
        <div class="escolha"><p>(3/5) Escolha o complemento do prato:</p></div>
        <div class="cards-container">
            <div class="card">
                <label>
                    <input type="radio" name="complemento" value="feijao_preto" required>
                    <img src="img/feijao.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Feijão preto</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="complemento" value="lentilha" required>
                    <img src="img/lentilha.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Lentilha</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="complemento" value="molho_vermelho" required>
                    <img src="img/molhovermelho.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Molho vermelho</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="complemento" value="molho_branco" required>
                    <img src="img/molhobranco.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Molho branco</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="complemento" value="sem_complemento" required>
                    <img src="img/vazio.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Sem complemento ❌</p></div>
                </label>
            </div>
        </div>
        <br>
        <div class="escolha"><p>(4/5) Escolha o acompanhamento do prato:</p></div>
        <div class="cards-container">
            <div class="card">
                <label>
                    <input type="radio" name="acompanhamento" value="batata_frita" required>
                    <img src="img/batatafrita.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Batata frita</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="acompanhamento" value="pure_batata" required>
                    <img src="img/pure.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Purê de batata</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="acompanhamento" value="bolinho_arroz" required>
                    <img src="img/bolinho.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Bolinho de arroz</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="acompanhamento" value="polenta_frita" required>
                    <img src="img/polenta.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Poleta frita</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="acompanhamento" value="sem_acompanhamento" required>
                    <img src="img/vazio.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Sem acompanhamento ❌</p></div>
                </label>
            </div>
        </div>
        <br>
        <div class="escolha"><p>(5/5) Escolha a salada:</p></div>
        <div class="cards-container">
            <div class="card">
                <label>
                    <input type="radio" name="salada" value="alface_tomate" required>
                    <img src="img/alface.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Alface e tomate</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="salada" value="cenoura_beterraba" required>
                    <img src="img/cenoura.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Cenoura e beterraba</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="salada" value="repolho" required>
                    <img src="img/repolho.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Repolho</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="salada" value="salada_massa" required>
                    <img src="img/saladamassa.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Salada de massa</p></div>
                </label>
            </div>
            <div class="card">
                <label>
                    <input type="radio" name="salada" value="sem_salada" required>
                    <img src="img/vazio.jpg" class="card-img-top" alt="...">
                    <div class="card-body"><p class="card-text">Sem salada ❌</p></div>
                </label>
            </div>
        </div>
        <br>
        <div class="d-grid gap-2 col-6 mx-auto mb-5">
            <button class="btn btn-success" type="submit">Finalizar Pedido</button>
        </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>