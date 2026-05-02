<div class="container-fluid">
	<div class="card">
		<div class="card-body">
			<a href="pdf.php" class="btn btn-sm btn-info">Reporte pdf de registros</a>
			<a href="pdf2.php" class="btn btn-sm btn-info">Reporte pdf de total de ventas</a>
			<table class="table table-bordered">
		<thead>
			 <tr>

			<th>N°</th>
			<th>Nombre Cliente</th>
			<th>Direccion / Descripcion</th>
			<th>Email</th>
			<th>Telefono</th>
			<th>Estado</th>
			<th></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$i = 1;
			include 'db_connect.php';
			$qry = $conn->query("SELECT * FROM orders ");
			while($row=$qry->fetch_assoc()):
			 ?>
			 <tr>
			 		<td><?php echo $i++ ?></td>
			 		<td><?php echo $row['name'] ?></td>
			 		<td><?php echo $row['address'] ?></td>
			 		<td><?php echo $row['email'] ?></td>
			 		<td><?php echo $row['mobile'] ?></td>
			 		<?php if($row['status'] == 1): ?>
			 			<td class="text-center"><span class="badge badge-success">Realizado</span></td>
			 		<?php else: ?>
			 			<td class="text-center"><span class="badge badge-secondary">En Proceso</span></td>
			 		<?php endif; ?>
			 		<td>
			 			<button class="btn btn-sm btn-primary view_order" data-id="<?php echo $row['id'] ?>" >Ver Pedido</button>
						 <a href="ajax.php?action=delete_orders&id=<?php echo $row['id'] ?>" class="rem_cart btn btn-sm btn-outline-danger" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash"></i></a>

			 		</td>
			 </tr>
			<?php endwhile; ?>
		</tbody>
	</table>
		</div>
	</div>
	
</div>
<script>
	$('.view_order').click(function(){
		uni_modal('Order','view_order.php?id='+$(this).attr('data-id'))
	})
</script>