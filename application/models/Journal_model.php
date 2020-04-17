<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Journal_model extends RecordSet {

    private $rs;
    public $ci;

    public function __construct($myQuery = null, $myParam = null, $tName = null) {
        parent::__construct($myQuery, $myParam, $tName);

        $this->ci = & get_instance();
        $this->idInstitution = element('idInstitution', $this->ci->session->userdata('logdata'));
    }
    
    public function get_exercice() {
        $annee = 0;
        $res = $this->sql('SELECT id from dbs_compta_annee_fiscale where idInstitution =? order by isActif, id DESC ', $this->idInstitution);
        if($res){
            $annee = $res[0]->id;
        } else {
            $annee = $this->insert(
                    array('libelle'=>date('Y'),
                          'dateDebut' =>date('01/01/Y'),
                          'dateDebut' =>date('31/12/Y'),
                           'isActif' => 1,
                            'idInstitution' => $this->idInstitution
                        ), 'dbs_compta_annee_fiscale');
        }
        return $annee;
    }
    
    public function etudiant_generate_compte($idEtudiant, $intitule) {
        $res = $this->sql('Select autogenCompteetudiant from dbs_institution where id = '.$this->idInstitution);
        if ($res[0]->autogenCompteetudiant ==1) {
            $res = $this->sql('Select c.id, c.numero,idClasse, repportNouveau from dbs_compta_compte c, dbs_compta_correspondance_compte_institution cc '
                    . 'Where cc.idCompte=c.id and cc.idCorrespondance = 1 and cc.idInstitution = ?', $this->idInstitution);
            if ($res) {
                $numero = $res[0]->numero;
                $n = strlen($numero);
                $al = $this->config->item('account_length');
                $res1 = $this->sql('Select numero, idClasse from dbs_etudiant e, dbs_compta_compte c where c.id=e.idCompte order by e.id desc limit 1');
                if ($res1) {
                    $numero = $numero . str_pad(((substr($res1[0]->numero, $n) * 1) + 1), $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "repportNouveau" => $res[0]->repportNouveau,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $idEtudiant), 'dbs_etudiant');
                } else {
                    $numero = $numero . str_pad(1, $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "repportNouveau" => $res[0]->repportNouveau,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $idEtudiant), 'dbs_etudiant');
                }
            } else {
                return 0;
            }
        }
    }
    
    public function personnel_generate_compte($id, $intitule) {
        $res = $this->sql('Select autogenComptepersonnel from dbs_institution where id = '.$this->idInstitution);
        if ($res[0]->autogenComptepersonnel ==1) {
            $res = $this->sql('Select c.id, c.numero,idClasse, repportNouveau from dbs_compta_compte c, dbs_compta_correspondance_compte_institution cc '
                    . 'Where cc.idCompte=c.id and cc.idCorrespondance = 2 and cc.idInstitution=?', $this->idInstitution);
            if ($res) {
                $numero = $res[0]->numero;
                $n = strlen($numero);
                $al = $this->config->item('account_length');
                $res1 = $this->sql('Select numero, idClasse from dbs_rh_personnel p, dbs_compta_compte c where c.id=p.idCompte and p.idInstitution = ? order by p.id desc limit 1', $this->idInstitution);
                if ($res1) {
                    $numero = $numero . str_pad(((substr($res1[0]->numero, $n) * 1) + 1), $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "repportNouveau" => $res[0]->repportNouveau,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $id), 'dbs_rh_personnel');
                } else {
                    $numero = $numero . str_pad(1, $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "repportNouveau" => $res[0]->repportNouveau,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $id), 'dbs_rh_personnel');
                }
            } else {
                return 0;
            }
        }
    }
    
    public function enseignant_generate_compte($id, $intitule) {
        $account_personnel_auto = $this->config->item('account_personnel_auto') * 1;
        if ($account_personnel_auto) {
            $res = $this->sql('Select c.id, c.numero,idClasse from dbs_compta_compte c, dbs_compta_correspondance_compte_institution cc '
                    . 'Where cc.idCompte=c.id and cc.idCorrespondance = 3 and cc.idInstitution=?', $this->idInstitution);
            if ($res) {
                $numero = $res[0]->numero;
                $n = strlen($numero);
                $al = $this->config->item('account_length');
                $res1 = $this->sql('Select numero, idClasse from dbs_enseignant p, dbs_compta_compte c where c.id=p.idCompte and p.idInstitution=? order by p.id desc limit 1',$this->idInstitution);
                if ($res1) {
                    $numero = $numero . str_pad(((substr($res1[0]->numero, $n) * 1) + 1), $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $id), 'dbs_enseignant');
                } else {
                    $numero = $numero . str_pad(1, $al, '0', STR_PAD_LEFT);
                    $data = array(
                        "numero" => $numero,
                        "intitule" => $intitule,
                        "idClasse" => $res[0]->idClasse,
                        "idParent" => $res[0]->id,
                        "idInstitution" => $this->idInstitution
                    );
                    $idCpte = $this->insert($data, 'dbs_compta_compte');
                    $this->update(array('idCompte' => $idCpte), array('id' => $id), 'dbs_enseignant');
                }
            } else {
                return 0;
            }
        }
    }

    public function remise_auto_gen($id_remise) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 1 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            
            $r = $this->sql("SELECT e.idCompte, r.montant, r.idAnnee, dateRemise, if(r.id<100000,lpad(r.id,6,'0'),r.id) as ref, matricule AS etudiant
                                                    FROM dbs_etudiant e, dbs_finance_etudiant_remise r
                                                    WHERE r.idEtudiant =e.id  and r.id = ?
                                                  ", $id_remise);
            
            $d = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 6 ', $this->idInstitution);
            if ($d && $d[0]->idCompte > 0) {
                $debit = $d[0]->idCompte;
            } else {
                return 0;
            }
            
            if ($r[0]->idCompte > 0){
                $credit = $r[0]->idCompte;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 1 ', $this->idInstitution);
                if ($c && $c[0]->idCompte > 0) {
                    $credit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
            
            
            if (!$r) {
                return 0;
            }
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $r[0]->etudiant,
                "montant" => $r[0]->montant,
                "code" => $journal->code,
                "reference" => 'N°Remise ' . $r[0]->ref,
                "dateOperation" => $r[0]->dateRemise,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function charge_auto_gen($id_charge) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 2 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("SELECT e.idCompte, c.idAnnee, matricule AS etudiant, c.montant, c.numCharge as ref, dateCharge
                                                    FROM dbs_etudiant e, dbs_finance_etudiant_charge c
                                                    WHERE c.idEtudiant =e.id and c.id = ?
                                                  ", $id_charge);
            if($r[0]->idCompte){
                $debit = $r[0]->idCompte;
            } else {
                $d = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 1 ', $this->idInstitution);
                if ($d && $d[0]->idCompte > 0) {
                    $debit = $d[0]->idCompte;
                } else {
                    return 0;
                }
            }
            
            $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 6 ', $this->idInstitution);
            if ($c && $c[0]->idCompte > 0) {
                $credit = $c[0]->idCompte;
            } else {
                return 0;
            }

            
            if (!$r) {
                return 0;
            }
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $r[0]->etudiant,
                "montant" => $r[0]->montant,
                "code" => $journal->code,
                "reference" => 'N°Charge ' . $r[0]->ref,
                "dateOperation" => $r[0]->dateCharge,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function versement_auto_gen($id_versement) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 3 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("SELECT e.idCompte, b.idCompte as cptBank, v.dateVersement, v.montant, v.idAnnee, m.idCompte as compteTresorerie, v.numVersement as ref, matricule AS etudiant
                                                    FROM dbs_etudiant e, dbs_finance_etudiant_versement v left outer join dbs_finance_compte_bank b on b.id =v.idComptebank, dbs_finance_methode_paiement m
                                                    WHERE m.id = v.idMethode and v.idEtudiant =e.id and v.id = ?
                                                    ", $id_versement);
            
            if ($r && $r[0]->compteTresorerie > 0) {
                if($r[0]->cptBank > 0){
                    $debit = $r[0]->cptBank;
                } else {
                    $debit = $r[0]->compteTresorerie;
                }
            } else {
                return 0;
            }
            
            if ($r[0]->idCompte) {
                $credit = $r[0]->idCompte;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 1 ', $this->idInstitution);
                if ($c && $c[0]->idCompte > 0) {
                    $credit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
           
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $r[0]->etudiant,
                "montant" => $r[0]->montant,
                "code" => $journal->code,
                "reference" => 'N°Versement ' . $r[0]->ref,
                "dateOperation" => $r[0]->dateVersement,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function paiement_recu_auto_gen($id_paiement) {
        $JD = $this->sql('Select isActivated, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = 4 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("SELECT idAnnee, p.description as libelle,  b.idCompte as cptBank, t.idCompte,  m.id as compteTresorerie, datePaie, Concat(if(p.id<100000,lpad(p.id, 6,'0'),p.id),formNo) as ref, montant 
                            FROM dbs_finance_paiement_recu_autre p left outer join dbs_finance_compte_bank b on b.id =p.idComptebank, dbs_finance_methode_paiement m, dbs_finance_type_paiement t
                            WHERE t.id = p.idType and m.id = p.idMethode and p.id = ?",$id_paiement);
            
            if ($r && $r[0]->compteTresorerie > 0) {
                if($r[0]->cptBank > 0){
                    $debit = $r[0]->cptBank;
                } else {
                    $debit = $r[0]->compteTresorerie;
                }
            } else {
                return 0;
            }
            
            if ($r[0]->idCompte) {
                $credit = $r[0]->idCompte;
            } else {
                return 0;
            }
           
            $data = array(
                "libelle" => $r[0]->libelle,
                "montant" => $r[0]->montant,
                "code" => $journal->code,
                "reference" => 'N°Paiement ' . $r[0]->ref,
                "dateOperation" => $r[0]->datePaie,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function paiement_vacataire_auto_gen($id_salaire) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 5 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
           $p = $this->sql("SELECT p.idCompte, matricule, montantNet, (select sum(montant) from dbs_enseignant_salaire_element se, dbs_salaire_element e where se.idSalaire = s.id and e.id=se.idElement and type =1 ) as montantJournal, dateFin
                                                    FROM dbs_enseignant p, dbs_enseignant_salaire s
                                                    WHERE p.id=s.idEnseignant and s.id = ?
                                                  ", $id_salaire);
            if($p[0]->idCompte){
                $credit = $p[0]->idCompte;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 3', $this->idInstitution );
                if ($c && $c[0]->idCompte > 0) {
                    $credit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
            
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $p[0]->matricule,
                "montant" => $p[0]->montantJournal,
                "code" => $journal->code,
                "reference" => '-',
                "dateOperation" => $p[0]->dateFin,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            
            
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $p[0]->montantNet
                        ), 'dbs_compta_journal_detail');
                $res = $this->sql('Select if(type =1,montant,0) as debit, if(type=-1,montant,0) as credit,idCompte '
                        . 'from dbs_enseignant_salaire_element se, dbs_salaire_element e where se.idElement=e.id and se.idSalaire = ?',$id_salaire);
                if($res){
                    foreach ($res as $row) {
                        $this->insert(array(
                            'idJournal' => $id,
                            'idCompte' => $row->idCompte,
                            'debit' => $row->debit,
                            'credit' => $row->credit
                        ), 'dbs_compta_journal_detail');
                    }
                }
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function paiement_personnel_auto_gen($id_salaire) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 6 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
           $p = $this->sql("SELECT p.idCompte, matricule, montantNet, (select sum(montant) from dbs_rh_personnel_salaire_element se, dbs_salaire_element e where se.idSalaire = s.id and e.id=se.idElement and type =1 ) as montantJournal, dateFin
                                                    FROM dbs_rh_personnel p, dbs_rh_personnel_salaire s
                                                    WHERE p.id=s.idPersonnel and s.id = ?
                                                  ", $id_salaire);
            if($p[0]->idCompte){
                $credit = $p[0]->idCompte;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 2', $this->idInstitution );
                if ($c && $c[0]->idCompte > 0) {
                    $credit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
            
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $p[0]->matricule,
                "montant" => $p[0]->montantJournal,
                "code" => $journal->code,
                "reference" => '-',
                "dateOperation" => $p[0]->dateFin,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            
            
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $p[0]->montantNet
                        ), 'dbs_compta_journal_detail');
                $res = $this->sql('Select if(type =1,montant,0) as debit, if(type=-1,montant,0) as credit,idCompte '
                        . 'from dbs_rh_personnel_salaire_element se, dbs_salaire_element e where se.idElement=e.id and se.idSalaire = ?',$id_salaire);
                if($res){
                    foreach ($res as $row) {
                        $this->insert(array(
                            'idJournal' => $id,
                            'idCompte' => $row->idCompte,
                            'debit' => $row->debit,
                            'credit' => $row->credit
                        ), 'dbs_compta_journal_detail');
                    }
                }
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function paiement_effectuer_auto_gen($id_paiement) {
        $JD = $this->sql('Select isActivated,  idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai '
                        .'where t.id = ai.idTypeoperation and ai.idAuto = 7 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql('Select b.idCompte as cptBank, t.idCompte,  m.idCompte as compteTresorerie, CONCAT(if(d.id<100000,lpad(d.id,5,"0"),d.id), d.formNo) as ref, dateDepense, d.libelle, montant 
                    from dbs_finance_paiement_effectuer_autre_depense d left outer join dbs_finance_compte_bank b on b.id =d.idComptebank, dbs_finance_methode_paiement m, dbs_finance_type_depense t
                    where m.id = d.idMethode and d.id = ?
                    ',$id_paiement) ;
            
            
            if ($r[0]->idCompte) {
                $debit = $r[0]->idCompte;
            } else {
                return 0;
            }
            
            
            if ($r && $r[0]->compteTresorerie > 0) {
                if($r[0]->cptBank > 0){
                    $credit = $r[0]->cptBank;
                } else {
                    $credit = $r[0]->compteTresorerie;
                }
            } else {
                return 0;
            }
           
            $data = array(
                "libelle" => $r[0]->libelle,
                "montant" => $r[0]->montant,
                "code" => $journal->code,
                "reference" => 'N°Paiement ' . $r[0]->ref,
                "dateOperation" => $r[0]->dateDepense,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
    
    public function versement_salaire_vacataire_auto_gen($id_paiement) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 8 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("Select m.idCompte as compteTresorerie, e.idCompte as cptePerso, e.matricule, if(pay.id<100000,lpad(pay.id,6,'0'),pay.id) as ref,datePaie, pay.montantPayer, b.idCompte as cptBank, pay.idComptebank 
                             from dbs_finance_paiement_effectuer_vacataire pay left outer join dbs_finance_compte_bank b on b.id=pay.idComptebank, 
                                  dbs_finance_methode_paiement m, dbs_enseignant e, dbs_enseignant_salaire s
                             where e.id=s.idEnseignant and s.id = pay.idSalaire and m.id = pay.idMethode and pay.id = ? ",$id_paiement);
            if ($r && $r[0]->compteTresorerie > 0) {
                if($r[0]->cptBank > 0){
                    $credit = $r[0]->cptBank;
                } else {
                    $credit = $r[0]->compteTresorerie;
                }
            } else {
                return 0;
            }
            
            if ($r[0]->cptePerso) {
                $debit = $r[0]->cptePerso;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 2 ', $this->idInstitution);
                if ($c && $c[0]->idCompte > 0) {
                    $debit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
           
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $r[0]->matricule,
                "montant" => $r[0]->montantPayer,
                "code" => $journal->code,
                "reference" => 'N°Paiement ' . $r[0]->ref,
                "dateOperation" => $r[0]->datePaie,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montantPayer
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montantPayer,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
    
    public function versement_salaire_personnel_auto_gen($id_paiement) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 9 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("Select m.idCompte as compteTresorerie, e.idCompte as cptePerso, e.matricule, if(pay.id<100000,lpad(pay.id,6,'0'),pay.id) as ref,datePaie, pay.montantPayer, b.idCompte as cptBank, pay.idComptebank 
                             from dbs_finance_paiement_effectuer_personnel pay left outer join dbs_finance_compte_bank b on b.id=pay.idComptebank, 
                                  dbs_finance_methode_paiement m, dbs_rh_personnel e, dbs_rh_personnel_salaire s
                             where e.id=s.idPersonnel and s.id = pay.idSalaire and m.id = pay.idMethode and pay.id = ? ",$id_paiement);
            if ($r && $r[0]->compteTresorerie > 0) {
                if($r[0]->cptBank > 0){
                    $credit = $r[0]->cptBank;
                } else {
                    $credit = $r[0]->compteTresorerie;
                }
            } else {
                return 0;
            }
            
            if ($r[0]->cptePerso) {
                $debit = $r[0]->cptePerso;
            } else {
                $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 3 ', $this->idInstitution);
                if ($c && $c[0]->idCompte > 0) {
                    $debit = $c[0]->idCompte;
                } else {
                    return 0;
                }
            }
           
            $data = array(
                "libelle" => $journal->libelle . ' : N°Matricule ' . $r[0]->matricule,
                "montant" => $r[0]->montantPayer,
                "code" => $journal->code,
                "reference" => 'N°Paiement ' . $r[0]->ref,
                "dateOperation" => $r[0]->datePaie,
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $r[0]->montantPayer
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $r[0]->montantPayer,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
    
    public function etudiant_annulation_inscription($etudiant, $montant) {
        $JD = $this->sql('Select isActivated, a.libelle, idTypeoperation, code  from dbs_compta_type_operation t, dbs_compta_activation_auto_institution ai, dbs_compta_activation_auto a '
                . 'where t.id = ai.idTypeoperation and ai.idAuto = a.id and a.id = 2 and ai.idInstitution = ' . $this->idInstitution);
        if ($JD && $JD[0]->isActivated == 1) {
            
            $journal = $JD[0];
            $credit = 0;
            $debit = 0;
            $r = $this->sql("SELECT e.idCompte, matricule as etudiant FROM dbs_etudiant e WHERE e.id = ? ", $etudiant);

            if ($r[0]->idCompte) {
                $credit = $r[0]->idCompte;
            } else {
                $d = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 1 ', $this->idInstitution);
                if ($d && $d[0]->idCompte > 0) {
                    $credit = $d[0]->idCompte;
                } else {
                    return 0;
                }
            }

            $c = $this->sql('Select idCompte from dbs_compta_correspondance_compte c, dbs_compta_correspondance_compte_institution cc where cc.idCorrespondance = c.id and cc.idInstitution = ? and id = 6 ', $this->idInstitution);
            if ($c && $c[0]->idCompte > 0) {
                $debit = $c[0]->idCompte;
            } else {
                return 0;
            }

            if (!$r) {
                return 0;
            }

            $data = array(
                "libelle" => $journal->libelle . ' (Annulation) : N°Matricule ' . $r[0]->etudiant,
                "montant" => $montant,
                "code" => $journal->code,
                "reference" => '-',
                "dateOperation" => date('Y-m-d'),
                "idTypeoperation" => $journal->idTypeoperation,
                "typeJournal" => 'Auto',
                "idAnnee" => $this->get_exercice(),
                'createdBy' => element('idUser', $this->session->userdata('logdata')),
                "idInstitution" => $this->idInstitution
            );
            $id = $this->insert($data, "dbs_compta_journal");
            if ($id) {
                $numjournal = 'JL/' . date('Y') . '/' . str_pad($id, 7, '0', STR_PAD_LEFT);
                $this->update(array('numjournal' => $numjournal, 'numpiece' => $id), array('id' => $id), 'dbs_compta_journal');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $credit,
                    'debit' => 0,
                    'credit' => $montant
                        ), 'dbs_compta_journal_detail');
                $this->insert(array(
                    'idJournal' => $id,
                    'idCompte' => $debit,
                    'debit' => $montant,
                    'credit' => 0
                        ), 'dbs_compta_journal_detail');
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
    

}
