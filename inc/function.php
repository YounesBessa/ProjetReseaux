<?php

function cleanXss($value)
{
  return trim(strip_tags($value));
}

function br()
{
  echo '<br>';
}

function debug($tableau)
{
  echo '<pre>';
  print_r($tableau);
  echo '</pre>';
}
// VALIDATION
function validText($errors, $value, $key, $min, $max, $empty = true)
{
  if (!empty($value)) {
    if (strlen($value) < $min) {
      $errors[$key] = 'Min ' . $min . ' caractères';
    } elseif (strlen($value) > $max) {
      $errors[$key] = 'Max ' . $max . ' caractères';
    }
  } else {
    if ($empty) {
      $errors[$key] = 'Veuillez renseigner ce champ';
    }
  }
  return $errors;
}

function checkEmail($errors, $data, $key)
{
  if (!filter_var($data, FILTER_VALIDATE_EMAIL)) $errors[$key] = 'Cette adresse mail est invalide';
  return $errors;
}
function select($pdo, $table, $selectedColumn = '*', $whereColumn = null, $whereValue = null)
{
  $sql = 'SELECT ' . $selectedColumn . ' FROM ' . $table;
  if ($whereColumn && $whereValue) $sql .= ' WHERE ' . $whereColumn . ' = :whereValue';
  $query = $pdo->prepare($sql);
  if ($whereColumn && $whereValue) $query->bindValue(':whereValue', $whereValue);
  $query->execute();
  $result = $query->fetch();
  return $result;
}

function checkField($errors, $data, $key, $min, $max)
{
  if (!empty($data)) {
    if (mb_strlen($data) < $min) {
      $errors[$key] = 'Min ' . $min . ' caractères';
    } elseif (mb_strlen($data) > $max) {
      $errors[$key] = 'Max ' . $max . ' caractères';
    }
  } else {
    $errors[$key] = 'Veuillez renseigner ce champ';
  }
  return $errors;
}

function update($pdo, $table, $values, $whereColumn, $whereValue)
{
  if (!is_array($values)) return;

  $strValues = implode(', ', $values);
  $sql = 'UPDATE ' . $table . ' SET ' . $strValues . ' WHERE ' . $whereColumn . ' = :whereValue';
  $query = $pdo->prepare($sql);
  $query->bindValue(':whereValue', $whereValue);
  $query->execute();
}

function pagination($page, $num, $count)
{ ?>
  <ul>
    <?php if ($page > 1) { ?>
      <li><a href="index.php?page=<?php echo ($page - 1); ?>">Précédent</a></li>
    <?php } ?>
    <?php if ($page * $num < $count) { ?>
      <li><a href="index.php?page=<?php echo ($page + 1); ?>">Suivant</a></li>
    <?php } ?>
  </ul>
<?php }

function pagination2($page, $num, $count)
{
  $html = '';
  $html .= '<ul>';
  if ($page > 1) {
    $html .= '<li><a href="index.php?page=' . ($page - 1) . '">Précédent</a></li>';
  }
  if ($page * $num < $count) {
    $html .= '<li><a href="index.php?page=' . ($page + 1) . '">Suivant</a></li>';
  }
  $html .= '</ul>';
  return $html;
}

function formatageDate($valueDate)
{
  return date('d/m/Y à H:i', strtotime($valueDate));
}

function generateRandomString($length = 10)
{
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
    $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}

function isLogged()
{
  if (!empty($_SESSION['user'])) {
    if (!empty($_SESSION['user']['id']) && is_numeric($_SESSION['user']['id'])) {
      if (!empty($_SESSION['user']['pseudo'])) {
        if (!empty($_SESSION['user']['role'])) {
          if ($_SESSION['user']['role'] == 'abonne' || $_SESSION['user']['role'] == 'admin') {
            if (!empty($_SESSION['user']['ip']) && $_SESSION['user']['ip'] == $_SERVER['REMOTE_ADDR']) {
              return true;
            }
          }
        }
      }
    }
  }
  return false;
}


function showJson($data)
{
  header("Content-type: application/json");
  $json = json_encode($data, JSON_PRETTY_PRINT);
  if ($json) {
    die($json);
  } else {
    die('error in json encoding');
  }
}
