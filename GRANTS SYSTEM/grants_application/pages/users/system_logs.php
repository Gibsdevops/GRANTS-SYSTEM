<?php
$user_log = DB::getInstance()->query("select * from logs order by log_time desc");
foreach ($user_log->results() as $log_list) :
    ?>
    <div class="list-group">
        <a href="#" class="list-group-item">
            <span class="badge"><?php echo $log_list->log_time; ?></span>
            <i class="fa fa-fw fa-comment"></i> <?php echo $log_list->log_action; ?>
        </a>
    </div>
<?php endforeach; ?>
