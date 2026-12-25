{{-- Current gateways are the ones SciGaP runs, linked to their own address.
     Previous gateways link only to a working successor or project site. Links checked 2026-12-25. --}}
<?php
$currentGateways = [
    ['AMOS Gateway', 'Atomic, Molecular, and Optical Physics', 'https://amos-gateway.org/'],
    ['Enveomics Gateway', 'Microbial Genomics', 'https://enveomics.scigap.org/'],
    ['GeoGateway', 'Geo Science', 'https://geo.scigap.org/'],
    ['InterACTWEL Science Gateway', 'Natural Resources Management Decisions Support', 'https://js2.interactwel.scigap.org/'],
    ['MiGA Gateway', 'Microbial Genomics', 'https://gateway.microbial-genomes.org/'],
    ['SciGaP Testing Portal', 'Computer & Information Science & Engineering', 'https://portal.scigap.org/'],
    ['SEAGrid Gateway', 'Chemistry & Engineering', 'https://seagrid.org/'],
    ['SimVascular Gateway', 'Cardiovascular Simulation', 'https://gateway.simvascular.org/'],
    ['SMILES Gateway', 'Chemistry', 'https://js2.smiles.scigap.org/'],
    ['SnowVision Gateway', 'Archaeology', 'https://snowvision.scigap.org/'],
    ['UltraScan Gateway', 'Biophysics', 'https://django.ultrascan.scigap.org/'],
];
$previousGateways = [
    'Domain and Application Gateways' => [
        ['BCB Gateway', 'Medicine'],
        ['ChemCompute', 'Chemistry', 'https://chemcompute.org/', 'ChemCompute'],
        ['CIPRES Gateway', 'Systematic & Population Biology', 'https://www.phylo.org/', 'CIPRES'],
        ['Computational Systems Biology Group (CSBG) Gateway', 'Biological Science', 'https://www.brylinski.org/', 'Brylinski Lab'],
        ['Data Discovery Studio', 'Geoscience', 'https://github.com/CINERGI', 'Project code'],
        ['DELTA Gateway', 'Applied Topology in Chemistry'],
        ['Distant Reader Gateway', 'Library Science', 'https://github.com/ericleasemorgan/reader', 'Project code'],
        ['dREG Gateway', 'Genetics & Nucleic Acids', 'https://dreg.dnasequence.org/', 'dREG'],
        ['Electron-Phonon-Wannier (EPW) Gateway', 'Material Science', 'https://epw-code.org/', 'EPW code'],
        ['Immune Portal', 'Medicine'],
        ['Indiana Future Water Gateway', 'Hydrology', 'https://futurewater.indiana.edu/', 'FutureWater'],
        ['IU Nano Confinement Gateway', 'Materials Research', 'https://softmaterialslab.github.io/nanoconfinement-md/', 'Project site'],
        ['Longitudinal GWAS Gateway', 'Biostatistics'],
        ['NextGen Thermodynamics Database Gateway', 'Geochemistry & Environmental Science', 'https://models.earth.indiana.edu/', 'Geochemical Modeling Gateway'],
        ['NSG Gateway', 'Neuroscience Biology', 'https://www.nsgportal.org/', 'NSG portal'],
        ['Phasta Gateway', 'Mechanical Engineering', 'https://github.com/PHASTA/phasta', 'PHASTA code'],
        ['Prostate Cancer Prediction Gateway', 'Health Science'],
        ['QUSP Gateway, Colorado School of Mines', 'Quantum Simulation'],
        ['RegSNPs Gateway', 'Medicine', 'https://regsnps-intron.ccbb.indianapolis.iu.edu/', 'regSNP-intron'],
        ['Searching-SRA Gateway', 'Bio-informatics and Biology', 'https://github.com/linsalrob/SearchSRA', 'Project code'],
        ['SimCCS Gateway', 'Geology Survey', 'https://www.lanl.gov/engage/organizations/cels/ees-division/scientific-software/simccs', 'SimCCS at Los Alamos'],
        ['Single Cell RNA Sequencing Gateway', 'Genetic Science', 'https://github.com/jingshuw/SAVERX', 'SAVER-X code'],
        ['SMALTR Gateway', 'Chemistry'],
        ['TopPIC Gateway', 'Medicine', 'https://www.toppic.org/software/toppic/', 'TopPIC Suite'],
    ],
    'Campus Gateways' => [
        ['Georgia Institute of Technology', 'Generic Applications', 'https://pace.gatech.edu/', 'PACE'],
        ['Georgia State University', 'Generic Applications', 'https://hemera.rs.gsu.edu/', 'Campus portal'],
        ['Indiana University', 'Generic Applications', 'https://red.uits.iu.edu/', 'Research Desktop'],
        ['NCSA Industry', 'Generic Applications', 'https://www.ncsa.illinois.edu/resources-and-services/industry/', 'NCSA Industry program'],
        ['New Mexico State University', 'Generic Applications', 'https://ondemand.nmsu.edu/', 'Campus portal'],
        ['Oklahoma Innovation Institute', 'Chemistry & Engineering'],
        ['Oklahoma University', 'Chemistry & Engineering', 'https://ondemand.oscer.ou.edu/', 'Campus portal'],
        ['University of Alabama Birmingham', 'Generic Applications', 'https://docs.rc.uab.edu/cheaha/open_ondemand/', 'Campus portal guide'],
        ['University of Kentucky', 'Generic Applications', 'https://mcc-ood.ccs.uky.edu/', 'Campus portal'],
        ['University of South Dakota', 'Chemistry & Bio', 'https://rcg.usd.edu/', 'Research computing'],
        ['University of Southern Illinois', 'Generic Applications', 'https://oit.siu.edu/rcc/', 'Research computing'],
        ['University of Utah', 'Chemistry', 'https://ondemand.chpc.utah.edu/', 'Campus portal'],
        ['Virginia ACCORD', 'Generic Applications', 'https://accord.uvarc.io/', 'ACCORD'],
        ['West Virginia State University', 'Generic Applications'],
    ],
];
?>
<div class="row breathing-space">
  <div class="container">
    <h1 class="breathing-space">Our Collaborators and Clients</h1>

    <h3>Current Gateways</h3>
    <hr>
    <table class="table table-condensed">
      <thead>
        <tr>
          <th class="col-xs-6">Title</th>
          <th class="col-xs-6">Field of Science</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($currentGateways as list($title, $field, $url))
        <tr>
          <td><a href="{{ $url }}" target="_blank" rel="noopener">{{ $title }}</a></td>
          <td>{{ $field }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <h3>Previous Gateways</h3>
    <hr>
    <p>These gateways ran with SciGaP in the past. Where the work continues elsewhere, the last column links to it.</p>
    @foreach ($previousGateways as $group => $gateways)
    <h4>{{ $group }}</h4>
    <table class="table table-condensed">
      <thead>
        <tr>
          <th class="col-xs-5">Title</th>
          <th class="col-xs-4">Field of Science</th>
          <th class="col-xs-3">Continues at</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($gateways as $gateway)
        <tr>
          <td>{{ $gateway[0] }}</td>
          <td>{{ $gateway[1] }}</td>
          <td>@if (isset($gateway[2]))<a href="{{ $gateway[2] }}" target="_blank" rel="noopener">{{ $gateway[3] }}</a>@endif</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @endforeach
  </div>
</div>
