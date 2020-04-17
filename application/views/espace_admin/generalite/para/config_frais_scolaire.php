<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('generalite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('config_frais'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('config_frais'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('config_frais'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>generalite/config_frais_scolaire')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="config_fs_trans()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new'); ?></button>
            </div>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('filiere'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('montant'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('action'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($dataset) {
                        $f = '';
                        $i = 1;
                        foreach ($dataset as $row) {
                            if ($f !== $row->filiere) {
                                $f = $row->filiere;
                                ?>
                                <tr class="info">
                                    <td class="ac"><?php echo $i++; ?></td>
                                    <td colspan="3">
                                        <?php echo $row->filiere; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ac"> - </td>
                                    <td class="ar"><?php echo $row->niveau ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                    <td class="ac">
                                        <button onclick="config_frais_edit('<?php echo $row->idNiveau ?>', '<?php echo $row->idFiliere ?>', '<?php echo gl_format_number($row->montant) ?>')" type="button" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i></button>
                                    </td>
                                </tr>
                                <?php
                            } else {
                                ?>
                                <tr>
                                    <td class="ac"> - </td>
                                    <td class="ar"><?php echo $row->niveau ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                    <td class="ac">
                                        <button onclick="config_frais_edit('<?php echo $row->idNiveau ?>', '<?php echo $row->idFiliere ?>', '<?php echo gl_format_number($row->montant) ?>')" type="button" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i></button>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {

    });

    function config_frais_edit(niveau, filiere, montant) {
        var param = "niveau=" + niveau + '&filiere=' + filiere + '&montant=' + montant;
        ajaxpopupform("<?php echo base_url(); ?>generalite/config_frais_scolaire_trans", false, false, "me", param);

    }

    function config_fs_trans() {
        ajaxpopupform("<?php echo base_url(); ?>generalite/config_frais_scolaire_trans", false, false, "me");
    }

</script>

