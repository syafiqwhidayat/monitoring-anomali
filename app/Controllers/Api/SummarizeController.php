<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\KesimpulanAnomaliModel;

class SummarizeController extends ResourceController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KesimpulanAnomaliModel();
    }

    /**
     * GET /api/summarize/pending
     * Fetch data that needs to be summarized.
     */
    public function pending()
    {
        $data = $this->model->getPendingSummaries();

        if (empty($data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'No pending summaries found.',
                'data' => []
            ], 200);
        }

        return $this->respond([
            'status' => 'success',
            'message' => count($data) . ' pending summaries found.',
            'data' => $data
        ], 200);
    }

    /**
     * POST /api/summarize/update
     * Update a summary with the result from Ollama.
     */
    public function update($id=null)
    {
        $input = $this->request->getJSON();
        
        $id = $input['id'] ?? null;
        $hasil = $input['hasil_kesimpulan'] ?? null;

        if (!$id || !$hasil) {
            return $this->fail('Missing required fields: id and hasil_kesimpulan', 400);
        }

        if ($this->model->updateSummary($id, $hasil)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Summary updated successfully.'
            ], 200);
        }

        return $this->fail('Failed to update summary.', 500);
    }
}
