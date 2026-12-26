<?php defined('ABSPATH') || exit;
$conv=null;
?>
<h1 class="sr">Inbox</h1>
<div class="desk">
    <?php require __DIR__.'/list.php'?>
    <section class="pane-empty" aria-hidden="true">
        <?=rft_mark(64)?>
        <p class="h-card">Pick a conversation</p>
        <p>Customers waiting longest show an amber or red clock. The ring is the time left in their 24-hour reply window.</p>
        <p class="keys"><kbd>/</kbd> search <kbd>j</kbd> <kbd>k</kbd> move between conversations</p>
    </section>
</div>
