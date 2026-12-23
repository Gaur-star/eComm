<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    <title>Document</title>
</head>
<body>
    <div class="conatiner">
        <div class="row">
            <h2>UserLogin</h2>
            <div class="col-9">
                <form action="" method="post">
                    @csrf
                    <div class="col-3">
                        <label class="form-label" for="usrname">Name</label>
                        <input type="text" name="usrname" value="{{ old('usrname') }}" class="form-control" placeholder="user name">
                    </div>
                    <div class="col-3">
                        <label class="form-label" for="usrpass">Password</label>
                        <input type="text" name="usrpass" value="{{ old('usrpass') }}" class="form-control" placeholder="user name">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>