<?php
include 'temp/headr.php';

if (isset($_POST['reg'])) {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $login = $_POST['login'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];
    
    if (preg_match('/^[а-яА-Я\s]+$/u', $fio)) {
        if (preg_match('/^8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}$/', $phone)) {
            if (strlen($login >= 6)) {
                if (strlen($password1 >= 6)) {
                    $sql = 'select * from users where login = "'.$login.'"';
                    $user = $conect->query($sql)->fetch_assoc();

                    if (!$user) {
                      if ($password1 == $password2) {
                        $sql_user = 'insert into users (fio, phone, login, password, id_role) values ("'.$fio.'", "'.$phone.'", "'.$login.'", "'.password_hash($password1, PASSWORD_DEFAULT).'", 1)';
                        $conect->query($sql_user);

                        header('Location: auto.php');
                        exit;
                      }else{
                        echo 'Пароли не совпали!';
                      }  
                    }
                }else{
                    echo 'Пароль слишком маленький!';
                }
            }else{
                echo 'Логин слишком маленький!';
            }
        }else{
            echo 'Не правильно заполнен телефон!';
        }
    }else{
        echo 'Ф.И.О. не написаны на кирилице!';
    }
}
?>
<form method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите Ф.И.О.</label>
    <input required type="text" name="fio" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите телефон</label>
    <input required type="text" name="phone" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите логин</label>
    <input required type="text" name="login" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите пароль</label>
    <input required type="password" name="password1" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Повторить пароль</label>
    <input required type="password" name="password2" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="reg" class="btn btn-primary">Зарегистрироваться</button>
</form>
<?php
include 'temp/footer.php';
?>