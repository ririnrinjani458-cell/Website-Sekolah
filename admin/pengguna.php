<?php include 'header.php'; ?>

<!-- content -->
<div class="content">

	<div class="container">

		<div class="box">

			<div class="box-header">
				Pengguna
			</div>

			<div class="box-body">
				
				<a href="tambah-pengguna.php" class="text-green"><i class="fa fa-plus"></i> Tambah</a>

				<?php
					if (isset($_GET['success'])) {
						echo "<div class='alert alert-success'>" . $_GET['success'] . "</div>";
					}
				?>

				<!-- Form Pencarian -->
				<form action="">
					<div class="input-group">
						<input type="text" name="key" placeholder="Pencarian" value="<?= isset($_GET['key']) ? $_GET['key'] : '' ?>">
						<button type="submit"><i class="fa fa-search"></i></button>
					</div>
				</form>

				<!-- Tabel Data Pengguna -->
				<table class="table">
					<thead>
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Username</th>
							<th>Level</th>
							<th>Aksi</th>
						</tr>
					</thead>

					<tbody>
						<?php
							$no = 1;
							$where = " WHERE 1=1 ";

							// Pencarian
							if (isset($_GET['key']) && $_GET['key'] != '') {
								$key = mysqli_real_escape_string($conn, $_GET['key']);
								$where .= " AND nama LIKE '%$key%' ";
							}

							// Query data pengguna
							$pengguna = mysqli_query($conn, "SELECT * FROM pengguna $where ORDER BY id DESC");

							// Debug jika error
							if (!$pengguna) {
								die("Query error: " . mysqli_error($conn));
							}

							if (mysqli_num_rows($pengguna) > 0) {
								while ($p = mysqli_fetch_array($pengguna)) {
						?>
							<tr>
								<td><?= $no++ ?></td>
								<td><?= htmlspecialchars($p['nama']) ?></td>
								<td><?= htmlspecialchars($p['username']) ?></td>
								<td><?= htmlspecialchars($p['level']) ?></td>
								<td>
									<a href="edit-pengguna.php?id=<?= $p['id'] ?>" title="Edit Data" class="text-orange"><i class="fa fa-edit"></i></a>
									<a href="hapus.php?idpengguna=<?= $p['id'] ?>" onclick="return confirm('Yakin ingin hapus?')" title="Hapus Data" class="text-red"><i class="fa fa-times"></i></a>
								</td>
							</tr>
						<?php 
								}
							} else {
						?>
							<tr>
								<td colspan="5">Data tidak ditemukan.</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>

			</div>

		</div>

	</div>

</div>

<?php include 'footer.php'; ?>
