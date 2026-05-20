<?php

function generatePassword($length = 8) {

    // start with a blank password
    $password = "";

    // define possible characters - any character in this string can be
    // picked for use in the password, so if you want to put vowels back in
    // or add special characters such as exclamation marks, this is where
    // you should do it
    $possible = "2346789bcdfghjkmnpqrtvwxyzBCDFGHJKLMNPQRTVWXYZ";

    // we refer to the length of $possible a few times, so let's grab it now
    $maxlength = strlen($possible);

    // check for length overflow and truncate if necessary
    if ($length > $maxlength) {
        $length = $maxlength;
    }

    // set up a counter for how many characters are in the password so far
    $i = 0;

    // add random characters to $password until $length is reached
    while ($i < $length) {

        // pick a random character from the possible ones
        $char = substr($possible, mt_rand(0, $maxlength - 1), 1);

        // have we already used this character in $password?
        if (!strstr($password, $char)) {
            // no, so it's OK to add it onto the end of whatever we've already got...
            $password .= $char;
            // ... and increase the counter by one
            $i++;
        }
    }

    // done!
    return $password;
}

function escape($string) {
    return htmlentities($string);
}

function english_date($date) {
    $create_date = date_create($date);
    $new_date = date_format($create_date, "j M Y");
    return $new_date;
}
function calculateDateDifference($smallDate, $largeDate, $type) {
    $age = 0;
    $diff = strtotime($largeDate) - strtotime($smallDate);
    $age = ($type == "years") ? $diff / (60 * 60 * 24 * 30 * 12) : $age;
    $age = ($type == "months") ? $diff / (60 * 60 * 24 * 30) : $age;
    $age = ($type == "days") ? $diff / (60 * 60 * 24) : $age;
    return number_format($age);
}

function redirect($message, $url) {
    ?>
    <script type="text/javascript">
        //        function Redirect()
        //        {
        //            window.location = "<?php echo $url; ?>";
        //        }
        //        alert('<?php echo $message; ?>');
        //        setTimeout('Redirect()', 10);
        alert('<?php echo $message; ?>');
        window.location = "<?php echo $url; ?>"
    </script>
    <?php
}

function english_date_time($date) {
    $create_date = date_create($date);
    $new_date = date_format($create_date, "jS F Y l H:i:s a");
    return $new_date;
}

function increaseDateToDate($value, $type, $dateConvert) {
    $date = date_create($dateConvert);
    date_add($date, date_interval_create_from_date_string($value . ' ' . $type));
    return date_format($date, 'Y-m-d');
}

function ugandan_shillings($value) {
    $value = number_format($value, 0, ".", ",");
    return $value . " UGx";
}

function addMonthsToDate($months, $dateCovert) {
    $date = date_create($dateCovert);
    date_add($date, date_interval_create_from_date_string($months . ' months'));
    return date_format($date, 'Y-m-d');
}

function best_in_eight($other_marks, $math, $english) {
    $best = $math + $english;
    $division = 0;
    sort($other_marks);
    $number = count($other_marks);
    if ($number <= 6) {
        $best += array_sum($other_marks);
    } else if ($number > 6) {
        for ($n = 0; $n < 6; $n++) {
            $best += $other_marks[$n];
        }
    }
    return array($best, $division);
}

function positioning($number_array = array(), $totals_array = array()) {
    $array_positions = array();
    $new_totals = array();
    $position = 1;

    for ($i = 0; $i < count($totals_array); $i++) {
        if ($number_array[$i] == 1) {
            array_push($array_positions, $position);
            array_push($new_totals, $totals_array[$i]);
            $position++;
        } else {
            for ($x = 0; $x < $number_array[$i]; $x++) {
                array_push($array_positions, $position);
                array_push($new_totals, $totals_array[$i]);
            }
            $position += $number_array[$i];
        }
    }
    return array($array_positions, $new_totals);
}

function sendEmail($mail_from, $mail_to, $subject, $mail_body, $cc = NULL) {
    //send an email to the sponsor
    //$subject = 'Login to view Information About your Pupils At Hope Uganda';
    $headers = "From: " . strip_tags($mail_from) . "\r\n";
    $headers .= "Reply-To: " . strip_tags($mail_to) . "\r\n";
    $headers .= ($cc != NULL) ? "CC: " . $cc . "\r\n" : "";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    $message = '<html><body>'.$mail_body.'</body></html>';



    mail($mail_to, $subject, $message, $headers);
}
?>