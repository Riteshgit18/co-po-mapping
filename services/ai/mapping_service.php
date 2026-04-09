<?php
/**
 * AI Mapping Service
 * 
 * Handles CO-PO and CO-PO-PSO mapping using ChatGPT API with fallback logic.
 */

// Include database connection
require_once '../../includes/db.php';

// Get database connection
global $conn;

/**
 * Generate CO-PO mapping using ChatGPT API
 * 
 * @param array $cos - Array of Course Outcomes
 * @param array $pos - Array of Program Outcomes
 * @return array - Mapping results with justifications
 */
function generateCOPOMappingWithAI($cos, $pos) {
    // Check if API key is configured
    $apiKey = getenv('OPENAI_API_KEY') ?? '';
    
    if (empty($apiKey)) {
        // No API key configured, use fallback
        return generateCOPOMappingFallback($cos, $pos);
    }
    
    // Prepare CO and PO data for API
    $coData = [];
    foreach ($cos as $co) {
        $coData[] = [
            'code' => $co['co_code'],
            'description' => $co['co_description']
        ];
    }
    
    $poData = [];
    foreach ($pos as $po) {
        $poData[] = [
            'code' => $po['po_code'],
            'description' => $po['po_description']
        ];
    }
    
    // Create prompt for ChatGPT
    $prompt = "You are an academic expert in Outcome Based Education (OBE). 
    Analyze the following Course Outcomes (COs) and Program Outcomes (POs) and generate mapping values.
    
    COs:
    " . json_encode($coData, JSON_PRETTY_PRINT) . "
    
    POs:
    " . json_encode($poData, JSON_PRETTY_PRINT) . "
    
    For each CO-PO pair, assign a mapping value from 0 to 3:
    - 0: No correlation
    - 1: Low correlation (weak relationship)
    - 2: Moderate correlation (some relationship)
    - 3: High correlation (strong relationship)
    
    Also provide a brief justification (1-2 sentences) for each mapping with value > 0.
    
    Return the result in JSON format with this structure:
    {
        \"mappings\": [
            {
                \"co_code\": \"CO1\",
                \"po_code\": \"PO1\",
                \"mapping_value\": 2,
                \"justification\": \"CO1 directly addresses PO1 through practical application of concepts.\"
            }
        ]
    }
    
    Only return mappings with value > 0. Keep justifications concise and academic.";
    
    // Call ChatGPT API
    $response = callChatGPTAPI($prompt, $apiKey);
    
    if ($response === false) {
        // API call failed, use fallback
        return generateCOPOMappingFallback($cos, $pos);
    }
    
    // Parse API response
    $mappings = parseMappingResponse($response);
    
    return $mappings;
}

/**
 * Generate CO-PO-PSO mapping using ChatGPT API
 * 
 * @param array $cos - Array of Course Outcomes
 * @param array $pos - Array of Program Outcomes
 * @param array $psos - Array of Program Specific Outcomes
 * @return array - Mapping results with justifications
 */
function generateCOPOPSOMappingWithAI($cos, $pos, $psos) {
    // Check if API key is configured
    $apiKey = getenv('OPENAI_API_KEY') ?? '';
    
    if (empty($apiKey)) {
        // No API key configured, use fallback
        return generateCOPOPSOMappingFallback($cos, $pos, $psos);
    }
    
    // Prepare data for API
    $coData = [];
    foreach ($cos as $co) {
        $coData[] = [
            'code' => $co['co_code'],
            'description' => $co['co_description']
        ];
    }
    
    $poData = [];
    foreach ($pos as $po) {
        $poData[] = [
            'code' => $po['po_code'],
            'description' => $po['po_description']
        ];
    }
    
    $psoData = [];
    foreach ($psos as $pso) {
        $psoData[] = [
            'code' => $pso['pso_code'],
            'description' => $pso['pso_description']
        ];
    }
    
    // Create prompt for ChatGPT
    $prompt = "You are an academic expert in Outcome Based Education (OBE). 
    Analyze the following Course Outcomes (COs), Program Outcomes (POs), and Program Specific Outcomes (PSOs) and generate mapping values.
    
    COs:
    " . json_encode($coData, JSON_PRETTY_PRINT) . "
    
    POs:
    " . json_encode($poData, JSON_PRETTY_PRINT) . "
    
    PSOs:
    " . json_encode($psoData, JSON_PRETTY_PRINT) . "
    
    For each CO-PO and CO-PSO pair, assign a mapping value from 0 to 3:
    - 0: No correlation
    - 1: Low correlation (weak relationship)
    - 2: Moderate correlation (some relationship)
    - 3: High correlation (strong relationship)
    
    Also provide a brief justification (1-2 sentences) for each mapping with value > 0.
    
    Return the result in JSON format with this structure:
    {
        \"co_po_mappings\": [
            {
                \"co_code\": \"CO1\",
                \"po_code\": \"PO1\",
                \"mapping_value\": 2,
                \"justification\": \"CO1 directly addresses PO1 through practical application of concepts.\"
            }
        ],
        \"co_pso_mappings\": [
            {
                \"co_code\": \"CO1\",
                \"pso_code\": \"PSO1\",
                \"mapping_value\": 3,
                \"justification\": \"CO1 strongly aligns with PSO1 as it focuses on core programming skills.\"
            }
        ]
    }
    
    Only return mappings with value > 0. Keep justifications concise and academic.";
    
    // Call ChatGPT API
    $response = callChatGPTAPI($prompt, $apiKey);
    
    if ($response === false) {
        // API call failed, use fallback
        return generateCOPOPSOMappingFallback($cos, $pos, $psos);
    }
    
    // Parse API response
    $mappings = parseMappingResponse($response);
    
    return $mappings;
}

/**
 * Call ChatGPT API
 * 
 * @param string $prompt - The prompt to send
 * @param string $apiKey - OpenAI API key
 * @return string|false - API response or false on failure
 */
function callChatGPTAPI($prompt, $apiKey) {
    $url = 'https://api.openai.com/v1/chat/completions';
    
    $data = [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are a helpful academic assistant specializing in Outcome Based Education (OBE) and curriculum mapping.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 2000
    ];
    
    $ch = curl_init($url);
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    // Execute request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    // Check for errors
    if ($error) {
        error_log("ChatGPT API Error: " . $error);
        return false;
    }
    
    if ($httpCode !== 200) {
        error_log("ChatGPT API HTTP Error: " . $httpCode);
        return false;
    }
    
    return $response;
}

/**
 * Parse mapping response from ChatGPT
 * 
 * @param string $response - JSON response from API
 * @return array - Parsed mappings
 */
function parseMappingResponse($response) {
    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON Parse Error: " . json_last_error_msg());
        return [];
    }
    
    // Extract mappings from response
    $mappings = [];
    
    if (isset($result['choices']) && !empty($result['choices'])) {
        $content = $result['choices'][0]['message']['content'];
        
        // Try to parse JSON from content
        $jsonStart = strpos($content, '{');
        $jsonEnd = strrpos($content, '}');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonContent = substr($content, $jsonStart, $jsonEnd - $jsonStart + 1);
            $parsedData = json_decode($jsonContent, true);
            
            if (isset($parsedData['mappings'])) {
                $mappings = $parsedData['mappings'];
            }
        }
    }
    
    return $mappings;
}

/**
 * Generate CO-PO mapping using fallback logic (keyword-based)
 * 
 * @param array $cos - Array of Course Outcomes
 * @param array $pos - Array of Program Outcomes
 * @return array - Mapping results with justifications
 */
function generateCOPOMappingFallback($cos, $pos) {
    $mappings = [];
    
    // Define keyword mappings for common OBE terms
    $keywordMappings = [
        'engineering knowledge' => ['PO1', 'PO2'],
        'problem analysis' => ['PO2', 'PO3'],
        'design' => ['PO3', 'PO4'],
        'investigation' => ['PO4'],
        'modern tools' => ['PO5'],
        'ethics' => ['PO8'],
        'communication' => ['PO10'],
        'teamwork' => ['PO9'],
        'lifelong learning' => ['PO12']
    ];
    
    foreach ($cos as $co) {
        $coDesc = strtolower($co['co_description']);
        
        foreach ($pos as $po) {
            $poDesc = strtolower($po['po_description']);
            $poCode = $po['po_code'];
            
            // Calculate mapping value based on keyword overlap
            $mappingValue = 0;
            $justification = '';
            
            // Check for keyword matches
            foreach ($keywordMappings as $keywords => $relatedPOs) {
                if (in_array($poCode, $relatedPOs)) {
                    foreach ($keywords as $keyword) {
                        if (strpos($coDesc, $keyword) !== false) {
                            $mappingValue = 2; // Moderate correlation
                            $justification = "CO addresses " . $keyword . " which relates to " . $poCode . ".";
                            break 2;
                        }
                    }
                }
                if ($mappingValue > 0) break;
            }
            
            // Additional checks for stronger correlation
            if ($mappingValue > 0) {
                // Check for multiple keyword matches
                $matchCount = 0;
                foreach ($keywordMappings as $keywords => $relatedPOs) {
                    if (in_array($poCode, $relatedPOs)) {
                        foreach ($keywords as $keyword) {
                            if (strpos($coDesc, $keyword) !== false) {
                                $matchCount++;
                            }
                        }
                    }
                }
                
                if ($matchCount >= 2) {
                    $mappingValue = 3; // High correlation
                    $justification = "CO strongly aligns with " . $poCode . " through multiple related concepts.";
                }
            }
            
            // Only add mapping if value > 0
            if ($mappingValue > 0) {
                $mappings[] = [
                    'co_code' => $co['co_code'],
                    'po_code' => $poCode,
                    'mapping_value' => $mappingValue,
                    'justification' => $justification
                ];
            }
        }
    }
    
    return $mappings;
}

/**
 * Generate CO-PO-PSO mapping using fallback logic
 * 
 * @param array $cos - Array of Course Outcomes
 * @param array $pos - Array of Program Outcomes
 * @param array $psos - Array of Program Specific Outcomes
 * @return array - Mapping results with justifications
 */
function generateCOPOPSOMappingFallback($cos, $pos, $psos) {
    $mappings = [
        'co_po_mappings' => [],
        'co_pso_mappings' => []
    ];
    
    // Generate CO-PO mappings
    $coPoMappings = generateCOPOMappingFallback($cos, $pos);
    $mappings['co_po_mappings'] = $coPoMappings;
    
    // Generate CO-PSO mappings
    foreach ($cos as $co) {
        $coDesc = strtolower($co['co_description']);
        
        foreach ($psos as $pso) {
            $psoDesc = strtolower($pso['pso_description']);
            $psoCode = $pso['pso_code'];
            
            // Calculate mapping value based on keyword overlap
            $mappingValue = 0;
            $justification = '';
            
            // Extract keywords from PSO description
            $psoKeywords = explode(' ', $psoDesc);
            $psoKeywords = array_filter($psoKeywords, function($word) {
                return strlen($word) > 3;
            });
            
            // Check for keyword matches
            $matchCount = 0;
            foreach ($psoKeywords as $keyword) {
                if (strpos($coDesc, $keyword) !== false) {
                    $matchCount++;
                }
            }
            
            // Assign mapping value based on matches
            if ($matchCount >= 2) {
                $mappingValue = 3; // High correlation
                $justification = "CO strongly aligns with " . $psoCode . " through multiple related concepts.";
            } elseif ($matchCount == 1) {
                $mappingValue = 2; // Moderate correlation
                $justification = "CO addresses " . $psoCode . " through related concept.";
            }
            
            // Only add mapping if value > 0
            if ($mappingValue > 0) {
                $mappings['co_pso_mappings'][] = [
                    'co_code' => $co['co_code'],
                    'pso_code' => $psoCode,
                    'mapping_value' => $mappingValue,
                    'justification' => $justification
                ];
            }
        }
    }
    
    return $mappings;
}

/**
 * Save mapping to database
 * 
 * @param int $coId - CO ID
 * @param int $poId - PO ID
 * @param int $mappingValue - Mapping value (0-3)
 * @param string $justification - Mapping justification
 * @param int $userId - User ID who created mapping
 * @param string $academicYear - Academic year
 * @return bool - Success status
 */
function saveMappingToDatabase($coId, $poId, $mappingValue, $justification, $userId, $academicYear = '2024-2025') {
    global $conn;
    
    // Check if mapping already exists
    $checkSql = "SELECT id FROM mapping_co_po WHERE co_id = $coId AND po_id = $poId AND academic_year = '$academicYear'";
    $checkResult = executeQuery($conn, $checkSql);
    
    if (mysqli_num_rows($checkResult) > 0) {
        // Update existing mapping
        $sql = "UPDATE mapping_co_po 
                SET mapping_value = $mappingValue, 
                    justification = '" . sanitize_input($justification, $conn) . "',
                    mapped_by = $userId,
                    mapping_type = 'auto'
                WHERE co_id = $coId AND po_id = $poId AND academic_year = '$academicYear'";
    } else {
        // Insert new mapping
        $sql = "INSERT INTO mapping_co_po (co_id, po_id, mapping_value, justification, mapped_by, mapping_type, academic_year) 
                VALUES ($coId, $poId, $mappingValue, '" . sanitize_input($justification, $conn) . "', $userId, 'auto', '$academicYear')";
    }
    
    $result = executeQuery($conn, $sql);
    
    return $result !== false;
}

/**
 * Save CO-PSO mapping to database
 * 
 * @param int $coId - CO ID
 * @param int $psoId - PSO ID
 * @param int $mappingValue - Mapping value (0-3)
 * @param string $justification - Mapping justification
 * @param int $userId - User ID who created mapping
 * @param string $academicYear - Academic year
 * @return bool - Success status
 */
function saveCOPSOMappingToDatabase($coId, $psoId, $mappingValue, $justification, $userId, $academicYear = '2024-2025') {
    global $conn;
    
    // Check if mapping already exists
    $checkSql = "SELECT id FROM mapping_co_pso WHERE co_id = $coId AND pso_id = $psoId AND academic_year = '$academicYear'";
    $checkResult = executeQuery($conn, $checkSql);
    
    if (mysqli_num_rows($checkResult) > 0) {
        // Update existing mapping
        $sql = "UPDATE mapping_co_pso 
                SET mapping_value = $mappingValue, 
                    justification = '" . sanitize_input($justification, $conn) . "',
                    mapped_by = $userId,
                    mapping_type = 'auto'
                WHERE co_id = $coId AND pso_id = $psoId AND academic_year = '$academicYear'";
    } else {
        // Insert new mapping
        $sql = "INSERT INTO mapping_co_pso (co_id, pso_id, mapping_value, justification, mapped_by, mapping_type, academic_year) 
                VALUES ($coId, $psoId, $mappingValue, '" . sanitize_input($justification, $conn) . "', $userId, 'auto', '$academicYear')";
    }
    
    $result = executeQuery($conn, $sql);
    
    return $result !== false;
}

/**
 * Generate gap analysis suggestions
 * 
 * @param array $mappings - Current mappings
 * @param array $pos - Program Outcomes
 * @param array $psos - Program Specific Outcomes
 * @return array - Gap analysis results with suggestions
 */
function generateGapAnalysis($mappings, $pos, $psos) {
    $gaps = [];
    
    // Analyze CO-PO mappings for gaps
    $coPoMappings = $mappings['co_po_mappings'] ?? [];
    
    // Check for POs with no or weak mappings
    foreach ($pos as $po) {
        $poCode = $po['po_code'];
        
        // Count mappings for this PO
        $mappingCount = 0;
        $totalMappingValue = 0;
        
        foreach ($coPoMappings as $mapping) {
            if ($mapping['po_code'] === $poCode) {
                $mappingCount++;
                $totalMappingValue += $mapping['mapping_value'];
            }
        }
        
        // Identify gaps
        if ($mappingCount === 0) {
            $gaps[] = [
                'type' => 'zero_mapping',
                'po_code' => $poCode,
                'description' => "No COs mapped to " . $poCode,
                'severity' => 'high',
                'suggestions' => [
                    'Review COs to ensure alignment with ' . $poCode,
                    'Modify CO descriptions to include ' . $poCode . ' related concepts',
                    'Add course content that addresses ' . $poCode
                ]
            ];
        } elseif ($totalMappingValue / $mappingCount < 1.5) {
            $gaps[] = [
                'type' => 'weak_mapping',
                'po_code' => $poCode,
                'description' => "Weak mapping to " . $poCode,
                'severity' => 'medium',
                'suggestions' => [
                    'Strengthen CO descriptions to better align with ' . $poCode,
                    'Include more practical activities related to ' . $poCode,
                    'Add assignments focused on ' . $poCode . ' outcomes'
                ]
            ];
        }
    }
    
    // Analyze CO-PSO mappings for gaps
    $coPsoMappings = $mappings['co_pso_mappings'] ?? [];
    
    foreach ($psos as $pso) {
        $psoCode = $pso['pso_code'];
        
        // Count mappings for this PSO
        $mappingCount = 0;
        $totalMappingValue = 0;
        
        foreach ($coPsoMappings as $mapping) {
            if ($mapping['pso_code'] === $psoCode) {
                $mappingCount++;
                $totalMappingValue += $mapping['mapping_value'];
            }
        }
        
        // Identify gaps
        if ($mappingCount === 0) {
            $gaps[] = [
                'type' => 'zero_mapping',
                'pso_code' => $psoCode,
                'description' => "No COs mapped to " . $psoCode,
                'severity' => 'high',
                'suggestions' => [
                    'Review COs to ensure alignment with ' . $psoCode,
                    'Modify CO descriptions to include ' . $psoCode . ' related concepts',
                    'Add course content that addresses ' . $psoCode
                ]
            ];
        } elseif ($totalMappingValue / $mappingCount < 1.5) {
            $gaps[] = [
                'type' => 'weak_mapping',
                'pso_code' => $psoCode,
                'description' => "Weak mapping to " . $psoCode,
                'severity' => 'medium',
                'suggestions' => [
                    'Strengthen CO descriptions to better align with ' . $psoCode,
                    'Include more practical activities related to ' . $psoCode,
                    'Add assignments focused on ' . $psoCode . ' outcomes'
                ]
            ];
        }
    }
    
    return $gaps;
}

/**
 * Generate improvement suggestions for gaps
 * 
 * @param array $gap - Gap information
 * @return array - Suggested activities
 */
function generateImprovementSuggestions($gap) {
    $suggestions = [];
    
    // Define suggestion templates based on gap type
    $templates = [
        'zero_mapping' => [
            'Modify CO wording to include relevant keywords',
            'Add new COs that address the outcome',
            'Include case studies related to the outcome',
            'Add practical exercises focused on the outcome',
            'Conduct tutorials on the outcome topic'
        ],
        'weak_mapping' => [
            'Strengthen CO descriptions with specific action verbs',
            'Add more examples and applications',
            'Include project work related to the outcome',
            'Use assessment methods that measure the outcome',
            'Add guest lectures on the topic'
        ],
        'imbalance' => [
            'Redistribute COs to cover all outcomes',
            'Add supplementary materials',
            'Create interdisciplinary connections',
            'Use team projects to address multiple outcomes'
        ]
    ];
    
    $gapType = $gap['type'];
    
    if (isset($templates[$gapType])) {
        $suggestions = $templates[$gapType];
    }
    
    return $suggestions;
}

?>