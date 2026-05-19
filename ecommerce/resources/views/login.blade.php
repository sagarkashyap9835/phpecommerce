@extends("master")

@section("content")

<style>
    .login-page{
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f5f5f5;
    }

    .form-box{
        width: 400px;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
</style>

<div class="container-fluid login-page">

    <div class="form-box">

        <h2 class="text-center mb-4">Login Form</h2>

        <form>

            <div class="form-group">
                <label>Email address</label>

                <input 
                    type="email" 
                    class="form-control" 
                    placeholder="Enter email">

                <small class="form-text text-muted">
                    We'll never share your email with anyone else.
                </small>
            </div>

            <div class="form-group">
                <label>Password</label>

                <input 
                    type="password" 
                    class="form-control" 
                    placeholder="Password">
            </div>

            <div class="form-check mb-3">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    id="check">

                <label class="form-check-label" for="check">
                    Check me out
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Submit
            </button>

        </form>

    </div>

</div>

@endsection