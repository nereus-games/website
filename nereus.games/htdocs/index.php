<?php
  // LANGUAGE DETECTION
  $available = ["en", "fr"];
  $lang = "en"; // default option
  // checking browser prefered languages
  if (!empty($_SERVER["HTTP_ACCEPT_LANGUAGE"])):
    $preferred = explode(",", $_SERVER["HTTP_ACCEPT_LANGUAGE"]);
    foreach ($preferred as $language):
      $language = substr(trim($language), 0, 2);
      if (in_array($language, $available)):
        $lang = $language;
        break;
      endif;
    endforeach;
  endif;
  // REDIRECTION
  header("Location: /" . $lang . "/");
  exit();
