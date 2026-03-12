<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Create Music</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </head>
    <body>
        <nav class="nav-bar bg-light p-3">
            <h2>Music Gallery</h2>
        </nav>
        <div class="container mt-5">
            <div class="justify-content-center">
                <h2 class="fw-bold">Create Music</h2>

                <form action="{{route('music.store' )}} " method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name">Name</label><br>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Name">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="artist">Artist</label><br>
                        <input type="text" name="artist" id="artist" class="form-control" placeholder="Artist">
                        @error('artist')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="genre">Genre</label><br>
                        <input type="text" name="genre" id="genre" class="form-control" placeholder="Genre">
                        @error('genre')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="btn btn-outline-dark">Add Music</button>
                        <a href="/music" class="btn btn-outline-danger">Cancel</a>
                    </div>

                </form>
                
            </div>

        </div>

    </body>
    
</html>
