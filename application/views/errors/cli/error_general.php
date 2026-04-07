
<?php echo 'ERROR: '.$heading."\n"; ?>
<?php if (is_array($message)): foreach ($message as $m): echo $m."\n"; endforeach; else: echo $message."\n"; endif; ?>
