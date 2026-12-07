<?php /* Data dari MySQL diteruskan ke JavaScript dengan nama variabel yang sama seperti sebelumnya. */ ?>
<script>
    const sumateraProvinces = <?= jsonForScript($provinsiList) ?>;
    const komoditasData     = <?= jsonForScript($komoditasList) ?>;
    const wisataData        = <?= jsonForScript($wisataList) ?>;
    const kulinerData       = <?= jsonForScript($kulinerList) ?>;
    const kabupatenList     = <?= jsonForScript($kabupatenList) ?>;
</script>