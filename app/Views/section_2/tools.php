<section id="tools-section" class="content-section">
                <div class="section-header">
                    <div class="section-title d-flex align-items-center gap-2">
                        <i class="fas fa-tools text-primary"></i>
                        <h4 class="mb-0">Assessor Tools</h4>
                    </div>
                    <div class="section-actions">
                        <button class="btn btn-outline-secondary" onclick="refreshTools()">
                            <i class="fas fa-sync-alt me-1"></i> Refresh
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Quick Assessment Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-calculator fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title mb-3">Quick Assessment</h5>
                                <p class="card-text text-muted mb-4">Calculate property values quickly using our
                                    assessment calculator tool</p>
                                <button class="btn btn-primary" onclick="openQuickAssessment()">
                                    <i class="fas fa-play me-2"></i>Open Tool
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Property Search Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-search fa-3x text-info"></i>
                                </div>
                                <h5 class="card-title mb-3">Property Search</h5>
                                <p class="card-text text-muted mb-4">Find properties by various criteria and filters</p>
                                <button class="btn btn-info text-white" onclick="openPropertySearch()">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Report Generator -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-file-alt fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title mb-3">Report Generator</h5>
                                <p class="card-text text-muted mb-4">Generate comprehensive assessment reports and
                                    analytics</p>
                                <button class="btn btn-success" onclick="openReportGenerator()">
                                    <i class="fas fa-file-alt me-2"></i>Generate
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Data Export Tool -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-download fa-3x text-warning"></i>
                                </div>
                                <h5 class="card-title mb-3">Data Export</h5>
                                <p class="card-text text-muted mb-4">Export assessment data in various formats</p>
                                <button class="btn btn-warning text-white" onclick="openDataExport()">
                                    <i class="fas fa-download me-2"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Batch Assessment -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-layer-group fa-3x text-secondary"></i>
                                </div>
                                <h5 class="card-title mb-3">Batch Assessment</h5>
                                <p class="card-text text-muted mb-4">Process multiple properties simultaneously</p>
                                <button class="btn btn-secondary" onclick="openBatchAssessment()">
                                    <i class="fas fa-layer-group me-2"></i>Process Batch
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment History -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-history fa-3x text-dark"></i>
                                </div>
                                <h5 class="card-title mb-3">Assessment History</h5>
                                <p class="card-text text-muted mb-4">View and track assessment records over time</p>
                                <button class="btn btn-dark" onclick="openAssessmentHistory()">
                                    <i class="fas fa-history me-2"></i>View History
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Assessment Settings -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-cog fa-3x text-muted"></i>
                                </div>
                                <h5 class="card-title mb-3">Assessment Settings</h5>
                                <p class="card-text text-muted mb-4">Configure assessment parameters and preferences</p>
                                <button class="btn btn-outline-secondary" onclick="openAssessmentSettings()">
                                    <i class="fas fa-cog me-2"></i>Configure
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Lot Plotter -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-map-marked-alt fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title mb-3">Lot Plotter</h5>
                                <p class="card-text text-muted mb-4">Plot property lots and view titles on Google Maps
                                </p>
                                <button class="btn btn-danger" onclick="openLotPlotter()">
                                    <i class="fas fa-map-marked-alt me-2"></i>Open Plotter
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Document Manager -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-folder-open fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title mb-3">Document Manager</h5>
                                <p class="card-text text-muted mb-4">Manage property documents and certificates</p>
                                <button class="btn btn-outline-primary" onclick="openDocumentManager()">
                                    <i class="fas fa-folder-open me-2"></i>Manage
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Analytics Dashboard -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-chart-bar fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title mb-3">Analytics Dashboard</h5>
                                <p class="card-text text-muted mb-4">View assessment statistics and trends</p>
                                <button class="btn btn-outline-success" onclick="openAnalyticsDashboard()">
                                    <i class="fas fa-chart-bar me-2"></i>View Analytics
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>