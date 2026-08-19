
<?php

include "../db.php";


$data=mysqli_query($con,

"SELECT 
payments.*,
students.name

FROM payments

JOIN students

ON payments.student_id=students.id

WHERE status='Pending'

");

?>


<h2>
Payment Requests
</h2>


<table border="1">


<tr>

<th>Name</th>
<th>Amount</th>
<th>TxID</th>
<th>Action</th>


</tr>


<?php while($row=mysqli_fetch_assoc($data)){ ?>


<tr>


<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['amount']; ?>
</td>


<td>
<?php echo $row['txid']; ?>
</td>



<td>


<a href="approve.php?id=<?php echo $row['id']; ?>">
Approve
</a>



<a href="reject.php?id=<?php echo $row['id']; ?>">
Reject
</a>



</td>


</tr>


<?php } ?>


</table>