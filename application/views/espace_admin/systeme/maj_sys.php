<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/flot/jquery.flot.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/flot/jquery.flot.pie.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/flot/jquery.flot.resize.js"></script>

<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">

            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('systeme'); ?></a> </li>

        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>

        </div>

    </div>
</div>

<div class="vd_content-section clearfix">
    <div class="row">
        <div class="col-md-4">
            <div class="vd_status-widget vd_bg-green widget">
                <div class="vd_panel-menu">
                    <div class=" menu entypo-icon smaller-font" data-rel="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cycle"></i> </div>
                </div>
                <!-- vd_panel-menu --> 

                <a href="javascript:" class="panel-body">
                    <div class="clearfix">
                        <span class="menu-icon">
                            <i class="fa fa-calendar"></i>
                        </span>
                        <span class="menu-value">
                            <?php echo $noYear; ?>
                        </span>  
                    </div>   
                    <div class="menu-text clearfix">
                        <?php echo $this->lang->line('noAnnee'); ?>
                    </div>                                                               
                </a>        
            </div>                    
        </div>
        <div class="col-md-4">
            <div class="vd_status-widget vd_bg-yellow widget">
                <div class="vd_panel-menu">
                    <div class=" menu entypo-icon smaller-font" data-rel="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cycle"></i> </div>
                </div>
                <!-- vd_panel-menu --> 

                <a href="javascript:" class="panel-body">
                    <div class="clearfix">
                        <span class="menu-icon">
                            <i class="fa fa-users"></i>
                        </span>
                        <span class="menu-value">
                            <?php echo $noUser ?>
                        </span>  
                    </div>   
                    <div class="menu-text clearfix">
                        <?php echo $this->lang->line('noUser'); ?>
                    </div>                                                               
                </a>        
            </div>                    
        </div>
        <div class="col-md-4">
            <div class="vd_status-widget vd_bg-red widget">
                <div class="vd_panel-menu">
                    <div class=" menu entypo-icon smaller-font" data-rel="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cycle"></i> </div>
                </div>
                <!-- vd_panel-menu --> 

                <a href="javascript:" class="panel-body">
                    <div class="clearfix">
                        <span class="menu-icon">
                            <i class="fa fa-institution"></i>
                        </span>
                        <span class="menu-value">
                            <?php echo $noIns ?>
                        </span>  
                    </div>   
                    <div class="menu-text clearfix">
                        <?php echo $this->lang->line('noIns'); ?>
                    </div>                                                               
                </a>        
            </div>                 
        </div>
        <!--col-md-12 --> 
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="vd_status-widget vd_bg-grey widget">
                <div class="vd_panel-menu">
                    <div class=" menu entypo-icon smaller-font" data-rel="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cycle"></i> </div>
                </div>
                <!-- vd_panel-menu --> 

                <a href="javascript:" class="panel-body">
                    <div class="clearfix">
                        <span class="menu-icon">
                            <i class="fa fa-cubes"></i>
                        </span>
                        <span class="menu-value">
                            <?php echo $currentVersion; ?>
                        </span>  
                    </div>   
                    <div class="menu-text clearfix">
                        <?php echo $this->lang->line('currentversion'); ?>
                    </div>                                                               
                </a>        
            </div>                    
        </div>
        <div class="col-md-6">
            <div class="vd_status-widget vd_bg-blue widget">
                <div class="vd_panel-menu">
                    <div class=" menu entypo-icon smaller-font" data-rel="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cycle"></i> </div>
                </div>
                <!-- vd_panel-menu --> 

                <a href="javascript:" class="panel-body">
                    <div class="clearfix">
                        <span class="menu-icon">
                            <i class="fa fa-cubes"></i>
                        </span>
                        <span class="menu-value">
                            ...
                        </span>  
                    </div>   
                    <div class="menu-text clearfix">
                        <?php echo $this->lang->line('latestversion'); ?>
                    </div>                                                               
                </a>        
            </div>                    
        </div>
    </div>
    <hr/>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 mgbt-sm-15">
            <form method="post" enctype="multipart/form-data" action="<?php echo base_url() ?>general/local_upgrade">
                <div class="panel widget panel-bd-left light-widget">
                    <div class="panel-body">
                        <h2 class="font-light"><?php echo $this->lang->line('maj'); ?></h2>
                        <input type="file"  name="sg_upgrator_file" />
                    </div>

                    <div class="panel-footer ar">
                        <input style="margin-left:5px;" type="submit" class="btn btn-sm btn-primary" value="<?php echo $this->lang->line('confirm'); ?>">

                    </div>
                </div>
            </form>
        </div>

    </div>

</div>
<style type="text/css">
</style>

</script>