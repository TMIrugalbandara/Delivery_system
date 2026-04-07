<?php
echo 'EXCEPTION: ' . (isset($type)    ? $type    : 'Exception') . "\n";
echo 'Message:   ' . (isset($message) ? $message : '')          . "\n";
echo 'File:      ' . (isset($filepath)? $filepath: '')          . "\n";
echo 'Line:      ' . (isset($line)    ? $line    : '')          . "\n";
if ( ! empty($trace)) {
    echo 'Trace:' . "\n" . $trace . "\n";
}
