<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    <div class="container mt-4 p-4 shadow rounded-3">
        <!-- Button trigger modal -->
        <button id="add" type="button" class="btn btn-outline-dark float-end" data-bs-toggle="modal" data-bs-target="#exampleModal">
            +Add Phone
        </button>
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Model</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Created_at</th>
                    <th>Updated_at</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                <tr>
                    <td>{{ $d['id'] }}</td>
                    <td>
                        <img src="{{ $d['image'] }}" width="40px" height="40px" class="rounded-circle" alt="">
                    </td>
                    <td>{{ $d['model'] }}</td>
                    <td>{{ $d['brand'] }}</td>
                    <td>${{ $d['price'] }}</td>
                    <td>{{ $d['description'] }}</td>
                    <td>{{ $d['created_at'] }}</td>
                    <td>{{ $d['updated_at'] }}</td>
                    <td>
                        <a href="/delete/{{ $d['id'] }}" onclick="return confirm('Are you sure?')"  class="btn btn-outline-danger">Delete</a>
                        <button id="edit" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-outline-warning">Edit</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="form" action="{{ url('insert') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="id">
                                <div class="mb-2">
                                    <label for="" class="form-label">Model</label>
                                    <input type="text" class="form-control" name="model" id="model" placeholder="Model">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Brand</label>
                                    <input type="text" class="form-control" name="brand" id="brand" placeholder="Brand">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Price</label>
                                    <input type="number" step="0.01" class="form-control" name="price" id="price" placeholder="Price">
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Description</label>
                                    <textarea class="form-control" name="description" id="description"></textarea>
                                </div>
                                <div class="mb-2">
                                    <label for="" class="form-label">Image</label>
                                    <input type="file"  class="form-control" name="image" id="image" placeholder="image">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" id="save" class="btn btn-primary">Save</button>
                                <button type="submit" id="update" class="btn btn-warning">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </table>
    </div>
</body>
</html>
<script>
    $(document).ready(function(){
        $('#add').click(function(){
            $('#save').show()
            $('#update').hide()
            $('#exampleModalLabel').text('Add Phone')
            $('#form').attr('action','{{ url("insert") }}')
            $('#form')[0].reset()
        })
        $(document).on('click','#edit',function(){
            $('#save').hide()
            $('#update').show()
            $('#exampleModalLabel').text('Update Phone')
            const row=$(this).closest('tr')
            const id=row.find('td:eq(0)').text().trim()
            const image=row.find('td:eq(1) img').attr('src')
            const model=row.find('td:eq(2)').text().trim()
            const brand=row.find('td:eq(3)').text().trim()
            const price=row.find('td:eq(4)').text().trim().slice(1)
            const description=row.find('td:eq(5)').text().trim()
            console.log(image);
            
            $('#price').val(price)
            $('#model').val(model)
            $('#brand').val(brand)
            $('#description').val(description)
            $('#id').val(id)

            $('#form').attr('action',`{{ url('edit/${id}') }}`)
        })
    })
</script>