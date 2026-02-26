<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Clustal Omega - Botanical World</title>
    
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,600;1,400&family=Federant&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/styles.css" rel="stylesheet" /> <style>
        body { color: #0A420A; background-color: #f9fff9; }
        .bg-plant-dark { background-color: #0A420A !important; color: white; }
        .btn-custom { background-color: #0A420A; color: white; border: 2px solid #0A420A; transition: all 0.3s; }
        .btn-custom:hover { background-color: #b5ffb9; color: #0A420A; box-shadow: 0 0 15px rgba(10, 66, 10, 0.4); }
        .form-control:focus, .form-select:focus { border-color: #0A420A; box-shadow: 0 0 5px rgba(10, 66, 10, 0.5); }
    </style>
</head>

<body>
    <header class="bg-plant-dark py-4 mb-5 text-center shadow">
        <div class="container">
            <h1 class="text-uppercase mb-0"><i class="fas fa-dna me-3"></i>Sequence Alignment</h1>
            <p class="lead mb-0">Powered by Clustal Omega</p>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card shadow border-0 rounded-lg mb-5">
                    <div class="card-header bg-plant-dark text-white text-center py-3">
                        <h4 class="mb-0">Configure your Run</h4>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="run.php" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-keyboard me-2"></i>Paste Sequences or IDs</label>
                                <p class="text-muted small mb-2">Supports raw FASTA format OR a list of UniProt/PDB IDs (one per line).</p>
                                <textarea class="form-control" name="sequences" rows="6" placeholder="e.g.&#10;>Sequence_1&#10;MKLL...&#10;OR&#10;P12345&#10;1A2B"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-file-upload me-2"></i>Or Upload FASTA File</label>
                                <input type="file" class="form-control" name="fasta_file" accept=".fa,.fasta,.txt">
                            </div>

                            <hr>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold"><i class="fas fa-file-code me-2"></i>Output Format</label>
                                    <select class="form-select" name="format">
                                        <option value="clu">Clustal (.aln)</option>
                                        <option value="fasta">FASTA (.fa)</option>
                                        <option value="msf">MSF (.msf)</option>
                                        <option value="phylip">Phylip (.phy)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold"><i class="fas fa-cogs me-2"></i>Additional Options</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="dealign" id="dealign" value="yes">
                                        <label class="form-check-label" for="dealign">
                                            Dealign input sequences (--dealign)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <a href="../index.html" class="btn btn-outline-secondary btn-lg me-2"><i class="fas fa-arrow-left me-2"></i>Back</a>
                                <button type="submit" class="btn btn-custom btn-lg"><i class="fas fa-play me-2"></i>Run Alignment</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
