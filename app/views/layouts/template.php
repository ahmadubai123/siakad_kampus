<?php

include __DIR__.'/header.php';

include __DIR__.'/navbar.php';

include __DIR__.'/sidebar.php';

?>

<div class="main-content">

<?php

if(isset($content))
{
    include $content;
}

?>

</div>

<?php

include __DIR__.'/footer.php';

?>