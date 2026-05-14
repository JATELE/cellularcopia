<!-- Header -->
<header class="main-header">
  <!-- Logo -->
  <a href="index2.html" class="logo">
    <!-- mini logo for sidebar mini 50x50 pixels -->
    <span class="logo-mini"><b>D</b>RS</span>
    <!-- logo for regular state and mobile devices -->
    <span class="logo-lg"><b>Ren</b>Taoo</span>
  </a>
  <!-- Header Navbar: style can be found in header.less -->
  <nav class="navbar navbar-static-top">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
      <span class="sr-only">Toggle navigation</span>
    </a>
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <!-- User Account: style can be found in dropdown.less -->
        <li class="dropdown user user-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
        
            <span class="hidden-xs">
              <?php //inicio
              echo $nombre_usuario . " " . $apellido_usuario
                //cierre 
                ?>
            </span>
          </a>
          <ul class="dropdown-menu">
            <!-- User image -->
            <li class="user-header">
              
              <p>
                <?php //inicio
                echo $nombre_usuario . " " . $apellido_usuario
                  //cierre 
                  ?> - Web Developer
                <small>Member since Nov. 2012</small>
              </p>
            </li>
            <!-- Menu Footer-->
            <li class="user-footer">
              <div class="pull-left">
                <a href="#" class="btn btn-default btn-flat">Perfil</a>
              </div>
              <div class="pull-right">
                <a href="../controllers/cerrar_sesion.php" class="btn btn-default btn-flat"> Cerrar Sesion</a>
              </div>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel" style="padding:10px;">
  <div style="display:flex; align-items:center; gap:10px;">
    
    <!-- Inicial -->
    <div style="
      width:35px;
      height:35px;
      border-radius:50%;
      background:#3c8dbc;
      color:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      font-weight:bold;
    ">
      <?php echo strtoupper(substr($nombre_usuario, 0, 1)); ?>
    </div>

    <!-- Nombre + estado -->
    <div>
      <p style="margin:0; font-weight:600; color:#fff;">
        <?php echo $nombre_usuario . " " . $apellido_usuario; ?>
      </p>

      <a href="#" style="color:#b8c7ce; font-size:12px;">
        <i class="fa fa-circle text-success"></i> Online
      </a>
    </div>

  </div>
</div>
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">MAIN NAVIGATION</li>
      <?php
      // 1 = ADMIN  -- 2 = USUARIO NORMAL
      if ($privilegios_usuario == 1) {
        ?>
        <!-- Inicio Escribimos el html -->
        <li class="active">
          <a href="dashboard.php"> <i class="fa fa-dashboard"></i> <span>Dashboard</span> </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user-plus"></i> <span>Clientes</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_clientes_registrar.php"><i class="fa fa-circle-o"></i>Registrar</a>
            </li>
            <li>
              <a href="panel_clientes_reportes.php"><i class="fa fa-circle-o"></i> Reportes</a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>Productos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_productos_registrar.php"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="panel_productos_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>TIendas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_tienda_registrar.php"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="panel_tienda_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
                <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>Arrendadores Particulares</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_arrendador_registra.php"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="panel_arrendador_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>Reservas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_reservas_registrar.php"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="panel_reservas_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li class="treeview">
  <a href="#">
    <i class="fa fa-gift"></i> <span>Beneficios</span>
    <span class="pull-right-container">
      <i class="fa fa-angle-left pull-right"></i>
    </span>
  </a>

  <ul class="treeview-menu">

    <li>
      <a href="panel_empresas_aliadas_registrar.php">
        <i class="fa fa-circle-o"></i> Registrar empresa aliada
      </a>
    </li>

    <li>
      <a href="panel_empresas_aliadas_reportes.php">
        <i class="fa fa-circle-o"></i> Reporte empresas aliadas
      </a>
    </li>

    <li>
      <a href="panel_beneficios_arrendador_registrar.php">
        <i class="fa fa-circle-o"></i> Registrar beneficio
      </a>
    </li>

    <li>
      <a href="panel_beneficios_arrendador_reportes.php">
        <i class="fa fa-circle-o"></i> Reporte beneficios
      </a>
    </li>

    <li>
      <a href="panel_beneficios_usados_reportes.php">
        <i class="fa fa-circle-o"></i> Beneficios usados
      </a>
    </li>

  </ul>
</li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i> <span>Usuarios</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_usuarios_registrar.php"><i class="fa fa-circle-o"></i> Registrar</a>
            </li>
            <li>
              <a href="panel_usuarios_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i> <span>Pagos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_pagos_registrar.php"><i class="fa fa-circle-o"></i> Registrar</a>
            </li>
            <li>
              <a href="panel_pagos_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <!-- Fin del escribir del html -->
        <?php
      } else {
        ?>
        <!-- Inicio Escribimos el html -->
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user-plus"></i> <span>Clientes</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_clientes_registrar.php"><i class="fa fa-circle-o"></i>Registrar</a>
            </li>
            <li>
              <a href="panel_clientes_reportes.php"><i class="fa fa-circle-o"></i> Reportes</a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>Productos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="#"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="#"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cube"></i> <span>TIendas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="panel_tienda_registrar.php"><i class="fa fa-circle-o"></i> Registrar </a>
            </li>
            <li>
              <a href="panel_tienda_reportes.php"><i class="fa fa-circle-o"></i> Reportes </a>
            </li>
          </ul>
        </li>
        <li>
          <a href="panel_venta.php"><i class="fa fa-shopping-cart"></i> <span>Ventas</span> </a>
        </li>
        <!-- Fin del escribir del html -->
        <?php
      }
      ?>
    </ul>
  </section>
  <!-- /.sidebar -->
</aside>