<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionstaff'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('conge'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('conge'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('list_conge'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/conge_staff')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('list_conge'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>

        <div id="paraAbsprof_displayer"  class="form-group">
            <div style="padding-top:10px;" class="row">
                <div class="col-md-5">
                    <label class="col-sm-5 control-label"><?php echo $this->lang->line("stardatefrom"); ?></label>
                    <div class="col-sm-7 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input id="profabs_startdate" name="profabs_startdate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="col-sm-2 control-label"><?php echo $this->lang->line("periode_to"); ?></label>
                    <div class="col-sm-7 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input id="profabs_enddate" name="profabs_enddate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="dd/mm/yyyy">
                        </div>  
                    </div>
                </div>
                <div class="col-md-2">
                    <button onclick="ajax_get_conge_list_staff(this)" class="btn btn-primary" title="<?php echo $this->lang->line("validate"); ?>" type="button"><i class="fa fa-check"></i></button>
                </div>
            </div>
            <hr>
        </div>
        <div class="width-100 text-right koriss-btn-action">
            <button id="btn_para_new_record_01" onclick="addnewrecord_abs()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newconge'); ?></button>
        </div>
        <table class="table table-hover" id="emp_conge_rec_datatable">
            <thead>
                <tr>
                    <th class="ac" style="max-width:30px;">#</th>
                    <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                    <th>
                        <?php echo $this->lang->line('tel'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('email'); ?>
                    </th>
                    <th class="ac">
                        <?php echo $this->lang->line('periode'); ?>
                    </th>
                    <th class="ac">
                        <?php echo $this->lang->line('noday'); ?>
                    </th>
                    <th style="max-width: 200px;" class="ac">
                        <?php echo $this->lang->line('action'); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $n = 0;
                if ($dataset) {
                    foreach ($dataset as $row) {
                        ?>
                        <tr>
                            <td class="ac"><?php echo ++$n; ?></td>
                            <td>
                                <?php echo $row->nompren; ?>
                            </td>
                            <td>
                                <?php echo $row->tel; ?>
                            </td>
                            <td>
                                <?php echo $row->email; ?>
                            </td>
                            <td class="ac"><?php echo date("d/m/Y", strtotime($row->dateDebut)) . " - " . date("d/m/Y", strtotime($row->dateFin)); ?></td>
                            <td class="ac"><?php echo floor((strtotime($row->dateFin) - strtotime($row->dateDebut)) / (60 * 60 * 24)); ?></td>
                            <td>
                                <div class="ac">
                                    <button class='btn btn-xs btn-primary' 
                                            data-target ="<?php echo $row->id; ?>"
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            id="ed012p_<?php echo $row->id; ?>"
                                            onclick='editrecord_staffConge(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>

                                    <button data-target ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                            class='btn btn-xs btn-danger' id="del09p_<?php echo $row->id; ?>" 
                                            onclick='confdel_record_staffconge(this)'> 
                                        <i class='fa fa-trash-o'></i> 
                                    </button>
                                </div>
                            </td>

                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {

        if (!skipreadyfunction) {
            var oTable = $("#emp_conge_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ;
                ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
            });

            $("#paraAbsprof_displayer .datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });

        }
    });
    skipreadyfunction = true;


    function editrecord_staffConge(me) {
        var para = "target_code=" + $(me).attr("data-target");
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/conge_staff_edit", false, false, "me", para);

    }

    function addnewrecord_abs() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/conge_staff_new", false, false, "me");
    }

    function confdel_record_staffconge(me) {
        confirmbox("ajax_del_record_staffconge('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function ajax_del_record_staffconge(meID) {
        var code = $("#" + meID).attr("data-target");
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/delete_conge_staff",
                data: {
                    code: code
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord") * 1 - 1)
                        var oTable = $("#emp_conge_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }

    function ajax_get_conge_list_staff() {
        var oTable = $("#emp_conge_rec_datatable").dataTable();
        oTable.fnClearTable();
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/get_list_conge_staff",
                data: {
                    dateFrom: $("#profabs_startdate").val(),
                    dateTo: $("#profabs_enddate").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0;

                                for (i = 0; i < n; i++) {

                                    var btn = '<button onclick="editrecord_staffConge(this)" id="ed012p_' + result.records[i].id + '" title="<?php echo $this->lang->line('edit'); ?>" data-target="' + result.records[i].id + '" class="btn btn-xs btn-primary"> <i class="fa fa-pencil"></i> </button>'
                                    btn += ' <button onclick="confdel_record_staffconge(this)" id="del09p_' + result.records[i].id + '" class="btn btn-xs btn-danger" title="<?php echo $this->lang->line('delete'); ?>" data-target="' + result.records[i].id + '"> <i class="fa fa-trash-o"></i> </button>';
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td>' + result.records[i].email + '</td>',
                                        '<td>' + date_format(result.records[i].dateDebut) + " - " + date_format(result.records[i].dateFin) + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].durree + '</div></td>',
                                        '<td><div class="ac width-100">' + btn + '</div></td>'
                                    ]);
                                }
                                break;
                            default:
                            //notify("<?php echo $this->lang->line(''); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify(err, null, "error");
        }
    }
</script>

