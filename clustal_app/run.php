<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Alignment Results - Botanical World</title>
    
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { color: #0A420A; background-color: #f9fff9; }
        .bg-plant-dark { background-color: #0A420A !important; color: white; }
        .result-box {
            background-color: #272822; /* Dunkler Hintergrund wie in Code-Editoren */
            color: #f8f8f2;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.9rem;
        }
        .btn-custom { background-color: #0A420A; color: white; border: 2px solid #0A420A; transition: all 0.3s; }
        .btn-custom:hover { background-color: #b5ffb9; color: #0A420A; }
    </style>
</head>

<body>
    <header class="bg-plant-dark py-4 mb-5 text-center shadow">
        <div class="container">
            <h1 class="text-uppercase mb-0"><i class="fas fa-poll-h me-3"></i>Alignment Results</h1>
        </div>
    </header>

    <div class="container mb-5">
        <?php
        $clustal = "clustalo";
        $errors = []; // Array zum Sammeln aller Fehler

        $tmpdir = "tmp_" . uniqid();
        if (!mkdir($tmpdir)) {
            $errors[] = "Server Error: Could not create temporary directory.";
        }

        $input_file = "$tmpdir/input.fa";
        $output_file = "$tmpdir/output.aln";
        $sequences = "";

        // ======================
        // INPUT PROCESSING
        // ======================
        if (!empty($_FILES['fasta_file']['tmp_name']) && $_FILES['fasta_file']['size'] > 0) {
            $sequences = file_get_contents($_FILES['fasta_file']['tmp_name']);
        } 
        elseif (!empty($_POST['sequences'])) {
            $input = trim($_POST['sequences']);
            $lines = explode("\n", $input);

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line == "") continue;

                // FASTA
                if ($line[0] == ">") {
                    $sequences = $input;
                    break;
                }
                // UniProt (Optimized for 6 to 10 character IDs)
                elseif (preg_match('/^[A-Z0-9]{6,10}$/', $line)) {
                    $url = "https://www.uniprot.org/uniprot/$line.fasta";
                    $data = @file_get_contents($url);
                    if ($data === FALSE) {
                        $errors[] = "Error fetching sequence for UniProt ID: <strong>$line</strong>. Ensure the ID is valid.";
                    } else {
                        $sequences .= $data . "\n";
                    }
                }
                // PDB
                elseif (preg_match('/^[0-9][A-Za-z0-9]{3}$/', $line)) {
                    $url = "https://www.rcsb.org/fasta/entry/$line";
                    $data = @file_get_contents($url);
                    if ($data === FALSE) {
                        $errors[] = "Error fetching sequence for PDB ID: <strong>$line</strong>. Ensure the ID is valid.";
                    } else {
                        $sequences .= $data . "\n";
                    }
                }
                else {
                    $errors[] = "Unknown input format detected: <strong>$line</strong>. Please provide FASTA, UniProt IDs, or PDB IDs.";
                }
            }
        } else {
            $errors[] = "No input provided. Please paste sequences or upload a file.";
        }

        // Check if sequences were actually found
        if (empty($errors) && trim($sequences) == "") {
            $errors[] = "No valid sequences could be extracted from your input.";
        }

        // ======================
        // RUN CLUSTAL (If no errors)
        // ======================
        if (empty($errors)) {
            file_put_contents($input_file, $sequences);

            $format = !empty($_POST["format"]) ? escapeshellarg($_POST["format"]) : "'clu'";
            $cmd = "$clustal -i $input_file -o $output_file --outfmt=$format --force";
            
            // Check for optional "dealign" parameter
            if (isset($_POST['dealign']) && $_POST['dealign'] == 'yes') {
                $cmd .= " --dealign";
            }
            
            $cmd .= " 2>&1"; // Capture stderr

            exec($cmd, $result, $status);

            if ($status != 0) {
                $errors[] = "Clustal Omega failed to process the sequences. Error log: <br><small>" . implode("<br>", $result) . "</small>";
            }
        }

        // ======================
        // OUTPUT RENDERING
        // ======================
        
        // IF ERRORS HAPPENED:
        if (!empty($errors)) {
            echo '<div class="alert alert-danger shadow-sm border-0" role="alert">';
            echo '<h4 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Analysis Failed</h4><hr>';
            echo '<ul class="mb-0">';
            foreach ($errors as $error) {
                echo "<li>$error</li>";
            }
            echo '</ul>';
            echo '</div>';
        } 
        
        // IF SUCCESSFUL:
        else {
            echo '<div class="card shadow-sm border-0">';
            echo '<div class="card-header bg-success text-white"><i class="fas fa-check-circle me-2"></i> Alignment Completed Successfully</div>';
            echo '<div class="card-body">';
            
            // Render Result in a nice dark box
            echo "<pre class='result-box'>" . htmlspecialchars(file_get_contents($output_file)) . "</pre>";
            
            // Download Button
            echo '<div class="text-center mt-4">';
            echo "<a href='$output_file' download='alignment_result.aln' class='btn btn-custom btn-lg'>";
            echo "<i class='fas fa-download me-2'></i>Download Alignment File";
            echo "</a>";
            echo '</div>';
            
            echo '</div></div>';
        }
        ?>

        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-redo me-2"></i>New Alignment</a>
            <a href="../index.html" class="btn btn-outline-dark ms-2"><i class="fas fa-home me-2"></i>Back to Home</a>
        </div>

    </div>
</body>
</html>
