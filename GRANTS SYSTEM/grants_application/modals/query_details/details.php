<?php
$query_id = $_GET['query_id'];

$Query = "select * from Audit_query  WHERE query_id = '$query_id' ORDER BY Query_id DESC";

?>

<div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <h4 class="modal-title">AUDIT QUERY DETAILS</h4> 
</div>
<div class="modal-body" >
<?php 
if (DB::getInstance()->checkRows($Query)) {?>
    <table class="table table-bordered">
        <thead><tr>
				<th>Query</th>
                <th>Criteria</th>
				<th>Cause</th>
				<th>Auditee</th>
				<th>Implication</th>
				<th>Received on</th>
                
            </tr></thead>
        <tbody>
            <?php
           $List = DB::getInstance()->querySample($MemberQuery);
            
            foreach ($List as $members):
            
            ?>
                <tr>
					<td><?php echo $members->query  ?></td>
                    <td><?php echo $members->criteria ?></td>
                    <td><?php echo $members->cause ?></td>
					<td><?php echo $members->audit ?></td>
					<td><?php echo $members->implication ?></td>
					<td><?php echo $members->uploaded_on ?></td>
                    
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
	    <?php
        } else {
         echo '<div class="alert alert-danger"><strong>This group has no students</strong></div>';
        }
     ?>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times"></i> <?php _e('Close'); ?></button>
</div>
