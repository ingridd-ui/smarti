
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick=""><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestexam'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestexam'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listeexam'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/liste_examen')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div id="row_list_examen">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="ajaxview('<?php echo base_url() ?>resultatscholaire/examen_annuel_new')" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newexamen'); ?></button>
            </div>
            <table id="list_examen" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th><?php echo $this->lang->line('codeexam'); ?></th>
                        <th><?php echo $this->lang->line('filiere'); ?></th>
                        <th><?php echo $this->lang->line('niveau'); ?></th>
                        <th><?php echo $this->lang->line('datedebut'); ?></th>
                        <th><?php echo $this->lang->line('datefin'); ?></th>
                        <th><?php echo $this->lang->line('pourcentage'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($dataset) {
                        foreach ($dataset as $row) {
                            ?>
                            <tr>
                                <td><?php echo $row->code; ?></td>
                                <td><?php echo $row->filiere; ?></td>
                                <td><?php echo $row->niveau; ?></td>
                                <td><?php echo $row->datedebut; ?></td>
                                <td><?php echo $row->datefin; ?></td>
                                <td><?php echo $row->pourcentage; ?></td>
                                <td class="ac">
                                     <button title="<?php echo $this->lang->line('view'); ?>" id="journal_btn_view_<?php echo $row->id ?>"  onclick="examen_view(<?php echo $row->id ?>)" type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button>
                                    <?php if (!$row->isConfirmed) { ?>
                                        <button title="<?php echo $this->lang->line('confirmer'); ?>" id="journal_btn_conf_<?php echo $row->id ?>"  onclick="examen_conf_confirmer(<?php echo $row->id ?>)" type="button" class="btn btn-success btn-sm"><i class="fa fa-thumbs-up"></i></button>
                                        <button title="<?php echo $this->lang->line('delete'); ?>" id="journal_btn_del_<?php echo $row->id ?>"  onclick="examen_conf_delete(<?php echo $row->id ?>)" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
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
<koriss class="hide" id="koriss_rpt_stat_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('statetud'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#list_examen").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100]
            });
        }
    });
    
    function examen_view(id){
        ajaxview("<?php echo base_url(); ?>resultatscholaire/examen_annuel_view", null, "id=" + id);
    }
    
    function examen_conf_confirmer(id){
        confirmbox('examen_confirmer('+ id +')')
    }
    
    function examen_confirmer(id){
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/examen_annuel_confirm",
                type: "post",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/liste_examen')
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }
    
    function examen_conf_delete(id){
        confirmbox('examen_delete('+ id +')')
    }
    
    function examen_delete(id){
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/examen_annuel_delete",
                type: "post",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/liste_examen')
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

</script>

