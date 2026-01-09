<?php
include 'db.php';
$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Core PHP CRUD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container mt-4">
<h4>User Form</h4>

<form id="userForm">
<input type="hidden" name="id" id="id">

<input class="form-control mb-2" name="name" placeholder="Name" required>
<input class="form-control mb-2" name="email" placeholder="Email" required>
<input class="form-control mb-2" name="contact" placeholder="Contact" required>

<div id="qualification_area">
    <div class="d-flex mb-2">
        <input class="form-control" name="qualification[]" placeholder="Qualification">
        <button type="button" class="btn btn-success ml-2" id="addMore">+</button>
    </div>
</div>

<button class="btn btn-primary">Save</button>
</form>

<hr>

<table class="table table-bordered">
<thead>
<tr>
<th>Name</th><th>Email</th><th>Contact</th><th>Qualification</th><th>Action</th>
</tr>
</thead>
<tbody id="userTable">
<?php foreach($users as $u): ?>
<tr id="row<?= $u['id'] ?>">
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['contact'] ?></td>
<td><?= implode(', ', json_decode($u['qualification'])) ?></td>
<td>
<button class="btn btn-warning btn-sm edit" data-id="<?= $u['id'] ?>">✏️</button>
<button class="btn btn-danger btn-sm delete" data-id="<?= $u['id'] ?>">🗑️</button>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<script>
$('#addMore').click(function(){
    $('#qualification_area').append(`
    <div class="d-flex mb-2">
        <input class="form-control" name="qualification[]">
        <button type="button" class="btn btn-danger ml-2 remove">-</button>
    </div>`);
});

$(document).on('click','.remove',function(){
    $(this).parent().remove();
});

// SAVE / UPDATE
$('#userForm').submit(function(e){
    e.preventDefault();
    let url = $('#id').val() ? 'update.php' : 'save.php';

    $.post(url, $(this).serialize(), function(){
        location.reload(); // exam safe
    });
});

// EDIT
$('.edit').click(function(){
    let id = $(this).data('id');
    $.get('edit.php?id='+id, function(res){
        let d = JSON.parse(res);

        $('#id').val(d.id);
        $('[name=name]').val(d.name);
        $('[name=email]').val(d.email);
        $('[name=contact]').val(d.contact);

        $('#qualification_area').html('');
        JSON.parse(d.qualification).forEach(q => {
            $('#qualification_area').append(`
            <div class="d-flex mb-2">
                <input class="form-control" name="qualification[]" value="${q}">
                <button type="button" class="btn btn-danger ml-2 remove">-</button>
            </div>`);
        });
    });
});

// DELETE
$('.delete').click(function(){
    if(confirm('Delete user?')){
        let id = $(this).data('id');
        $.get('delete.php?id='+id, function(){
            $('#row'+id).remove();
        });
    }
});
</script>

</body>
</html>
