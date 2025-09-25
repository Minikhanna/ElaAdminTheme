 <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index.html"><i class="menu-icon fa fa-laptop"></i>Dashboard </a>
                    </li>
                   
                    <li>
                        <a href="{{route('products.index')}}"> <i class="menu-icon ti-email"></i>Product </a>
                    </li>
                   <li>
                        <a href="{{route('category.index')}}"> <i class="menu-icon ti-email"></i>Category </a>
                    </li>
					<li>
                        <a href="{{route('customers.index')}}"> <i class="menu-icon ti-email"></i>Customers </a>
                    </li>
                    <li>
                        <a href="{{route('persons.index')}}"> <i class="menu-icon ti-email"></i>Vendors </a>
                    </li>
                    <li>
                        <a href="{{route('invoices.index')}}"> <i class="menu-icon ti-email"></i>Invoices </a>
                    </li>
                    
					
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside>