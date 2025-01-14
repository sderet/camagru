<div class="comment">
    <div class="username">
        <?php echo $comment["username"]; ?>
        <span class="posted-at">
            <?php echo $comment["date"]; ?>
        </span>
    </div>
    <div class="content">
        <?php echo htmlspecialchars($comment["content"], ENT_QUOTES); ?>
    </div>
</div>