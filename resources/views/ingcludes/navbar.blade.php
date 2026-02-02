<nav class="navbar navbar--expand-lg bg-body-tertiary mb-5">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="/">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/products">Pelanggan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/transactions">Produk</a>
</li>
            <li class="nav-item">
                <a class="nav-link" href="/transactions/create">Transaksi</a>
            </li>
        </ul>
    </div>
    <form action="/logout" method="post" class="d-flex">
        @csrf
        <button type="submit" class="btn btn-outline-danger">Logout</button>                
    </form>
</nav>
    