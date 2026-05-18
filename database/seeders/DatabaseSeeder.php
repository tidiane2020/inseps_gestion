<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Fourniture;
use App\Models\Materiel;
use App\Models\Fournisseur;
use App\Models\Besoin;
use App\Models\BonEntree;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ── Utilisateurs par défaut ────────────────────────────────────────
        $users = [
            [
                'ref_agent'  => 'ADM-001',
                'nom'        => 'ADMIN',
                'prenom'     => 'Super',
                'telephone'  => '77 000 00 01',
                'fonction'   => 'Administrateur Système',
                'login'      => 'admin',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
            ],
            [
                'ref_agent'  => 'DIR-001',
                'nom'        => 'DIALLO',
                'prenom'     => 'Mamadou',
                'telephone'  => '77 000 00 02',
                'fonction'   => 'Directeur Général',
                'login'      => 'direction',
                'password'   => Hash::make('direction123'),
                'role'       => 'directeur',
            ],
            [
                'ref_agent'  => 'AG-001',
                'nom'        => 'NDIAYE',
                'prenom'     => 'Fatou',
                'telephone'  => '77 000 00 03',
                'fonction'   => 'Chef de Service Administratif',
                'login'      => 'fndiaye',
                'password'   => Hash::make('personnel123'),
                'role'       => 'personnel',
            ],
            [
                'ref_agent'  => 'AG-002',
                'nom'        => 'SALL',
                'prenom'     => 'Ibrahima',
                'telephone'  => '77 000 00 04',
                'fonction'   => 'Agent Comptable',
                'login'      => 'isall',
                'password'   => Hash::make('personnel123'),
                'role'       => 'personnel',
            ],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(['login' => $u['login']], $u);
        }

        // ── Fournisseurs ──────────────────────────────────────────────────
        $fournisseurs = [
            ['nom' => 'CFAO Technologies Sénégal', 'adresse' => 'Dakar Plateau', 'telephone' => '33 822 00 00', 'email' => 'contact@cfao.sn'],
            ['nom' => 'Bureau Express', 'adresse' => 'Mermoz, Dakar', 'telephone' => '33 869 00 00', 'email' => 'ventes@bureauexpress.sn'],
            ['nom' => 'Imprimerie Graphique Sénégal', 'adresse' => 'Colobane, Dakar', 'telephone' => '33 825 00 00', 'email' => ''],
        ];
        foreach ($fournisseurs as $f) {
            Fournisseur::firstOrCreate(['nom' => $f['nom']], $f);
        }

        // ── Fournitures de bureau ─────────────────────────────────────────
        $fournitures = [
            ['code' => '4711', 'imm' => 'F-001', 'designation' => 'Rames de papier A4 (500 feuilles)', 'quantite' => 50, 'prix' => 3500, 'montant' => 175000],
            ['code' => '4711', 'imm' => 'F-002', 'designation' => 'Stylos bille bleus (boite de 50)', 'quantite' => 20, 'prix' => 2000, 'montant' => 40000],
            ['code' => '4712', 'imm' => 'F-003', 'designation' => 'Classeurs à levier A4', 'quantite' => 30, 'prix' => 1500, 'montant' => 45000],
            ['code' => '4712', 'imm' => 'F-004', 'designation' => 'Cahiers de brouillon (200 pages)', 'quantite' => 40, 'prix' => 800, 'montant' => 32000],
            ['code' => '4713', 'imm' => 'F-005', 'designation' => 'Cartouches d\'encre imprimante HP', 'quantite' => 10, 'prix' => 25000, 'montant' => 250000],
            ['code' => '4713', 'imm' => 'F-006', 'designation' => 'Trombones (boite de 100)', 'quantite' => 25, 'prix' => 500, 'montant' => 12500],
            ['code' => '4714', 'imm' => 'F-007', 'designation' => 'Enveloppes format A4 (paquet 50)', 'quantite' => 15, 'prix' => 3000, 'montant' => 45000],
        ];
        foreach ($fournitures as $f) {
            Fourniture::firstOrCreate(['imm' => $f['imm']], $f);
        }

        // ── Matériels ─────────────────────────────────────────────────────
        $materiels = [
            ['code' => '2181', 'imm' => 'M-001', 'designation' => 'Ordinateur de bureau Dell Optiplex', 'quantite' => 10, 'prix' => 450000, 'montant' => 4500000],
            ['code' => '2181', 'imm' => 'M-002', 'designation' => 'Imprimante multifonction Canon', 'quantite' => 5, 'prix' => 185000, 'montant' => 925000],
            ['code' => '2182', 'imm' => 'M-003', 'designation' => 'Photocopieuse Ricoh A4/A3', 'quantite' => 2, 'prix' => 1500000, 'montant' => 3000000],
            ['code' => '2182', 'imm' => 'M-004', 'designation' => 'Climatiseur split 1.5 CV', 'quantite' => 8, 'prix' => 350000, 'montant' => 2800000],
            ['code' => '2183', 'imm' => 'M-005', 'designation' => 'Table de bureau (120×80 cm)', 'quantite' => 15, 'prix' => 95000, 'montant' => 1425000],
            ['code' => '2183', 'imm' => 'M-006', 'designation' => 'Chaise de bureau ergonomique', 'quantite' => 20, 'prix' => 65000, 'montant' => 1300000],
            ['code' => '2184', 'imm' => 'M-007', 'designation' => 'Vidéoprojecteur Epson', 'quantite' => 3, 'prix' => 380000, 'montant' => 1140000],
        ];
        foreach ($materiels as $m) {
            Materiel::firstOrCreate(['imm' => $m['imm']], $m);
        }

        // ── Bons d'Entrée ─────────────────────────────────────────────────
        $bons = [
            ['num_bon_entree' => 'BE-2024-001', 'libelle' => 'Fournitures bureau 1er trimestre 2024', 'date_entree' => '2024-01-15', 'observation' => 'Livraison complète'],
            ['num_bon_entree' => 'BE-2024-002', 'libelle' => 'Matériels informatiques INSEPS', 'date_entree' => '2024-02-10', 'observation' => 'Dell et Canon reçus'],
            ['num_bon_entree' => 'BE-2024-003', 'libelle' => 'Consommables imprimantes', 'date_entree' => '2024-03-05'],
        ];
        foreach ($bons as $b) {
            BonEntree::firstOrCreate(['num_bon_entree' => $b['num_bon_entree']], $b);
        }

        // ── Besoins ───────────────────────────────────────────────────────
        $besoins = [
            ['ref_matiere' => 'F-008', 'designation' => 'Agrafeuses de bureau', 'nature' => 'Fourniture', 'quantite' => 10],
            ['ref_matiere' => 'F-009', 'designation' => 'Gommes et crayons (lot 100)', 'nature' => 'Fourniture', 'quantite' => 5],
            ['ref_matiere' => 'M-008', 'designation' => 'Armoire métallique 2 portes', 'nature' => 'Matériel', 'quantite' => 3],
            ['ref_matiere' => 'M-009', 'designation' => 'Téléphone IP fixe', 'nature' => 'Équipement', 'quantite' => 8],
        ];
        foreach ($besoins as $b) {
            \App\Models\Besoin::firstOrCreate(['ref_matiere' => $b['ref_matiere']], $b);
        }

        $this->command->info('✅ Base de données INSEPS peuplée avec succès !');
        $this->command->table(
            ['Rôle', 'Login', 'Mot de passe'],
            [
                ['Admin',      'admin',     'admin123'],
                ['Directeur',  'direction', 'direction123'],
                ['Personnel',  'fndiaye',   'personnel123'],
                ['Personnel',  'isall',     'personnel123'],
            ]
        );
    }
}
