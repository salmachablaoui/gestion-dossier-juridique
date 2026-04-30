@extends('layouts.app')

@section('title', 'Aide & Support - ANP Legal System')
@section('page-title', 'Aide & Support')

@section('content')
<style>
    .help-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    .help-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    
    .help-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .help-card h2 {
        font-size: 1rem;
        color: #1e293b;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .faq-item {
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }
    
    .faq-question {
        font-weight: 600;
        color: #1e3a6e;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
    }
    
    .faq-question:hover {
        color: #2952a3;
    }
    
    .faq-answer {
        display: none;
        padding: 10px 0 5px 20px;
        color: #64748b;
        line-height: 1.5;
        font-size: 0.85rem;
        border-left: 3px solid #1e3a6e;
        margin-top: 5px;
    }
    
    .faq-answer.show {
        display: block;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #334155;
        font-size: 0.8rem;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    textarea.form-control {
        resize: vertical;
    }
    
    .btn-send {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
    }
    
    .contact-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    .contact-item {
        text-align: center;
        padding: 15px;
        background: #f8fafc;
        border-radius: 12px;
    }
    
    .contact-item i {
        font-size: 1.3rem;
        color: #1e3a6e;
        margin-bottom: 8px;
    }
    
    .contact-item h4 {
        font-size: 0.8rem;
        margin-bottom: 5px;
    }
    
    .contact-item p {
        font-size: 0.7rem;
        color: #64748b;
    }
    
    @media (max-width: 768px) {
        .help-grid {
            grid-template-columns: 1fr;
        }
        
        .contact-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="help-container">
    <!-- Statistiques -->
    <div class="stats-cards">
        <div class="stat-card">
            <h3>Utilisateurs actifs</h3>
            <div class="number">{{ $stats['total_users'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Dossiers créés</h3>
            <div class="number">{{ $stats['total_dossiers'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Documents traités</h3>
            <div class="number">{{ $stats['total_documents'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Honoraires (DH)</h3>
            <div class="number">{{ number_format($stats['total_honoraires'], 0) }}</div>
        </div>
    </div>
    
    <div class="help-grid">
        <!-- FAQ -->
        <div class="help-card">
            <h2><i class="fas fa-question-circle"></i> Foire aux questions</h2>
            @foreach($faqs as $index => $faq)
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq({{ $index }})">
                    <span>{{ $faq['question'] }}</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="faq-answer-{{ $index }}">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Formulaire de contact -->
        <div class="help-card">
            <h2><i class="fas fa-envelope"></i> Contacter le support</h2>
            <form action="{{ route('system.help.send') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Sujet *</label>
                    <input type="text" name="subject" class="form-control" placeholder="Ex: Problème d'accès, question technique..." required>
                </div>
                <div class="form-group">
                    <label>Priorité</label>
                    <select name="priority" class="form-control">
                        <option value="low">🟢 Basse (Question générale)</option>
                        <option value="normal" selected>🟡 Normale (Problème mineur)</option>
                        <option value="high">🔴 Haute (Urgent / Bloquant)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="5" class="form-control" placeholder="Décrivez votre problème en détail..." required></textarea>
                </div>
                <button type="submit" class="btn-send">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </form>
            
            <!-- Coordonnées -->
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email</h4>
                    <p>support@anp.ma</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h4>Téléphone</h4>
                    <p>+212 5XX XXX XXX</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        answer.classList.toggle('show');
        
        const icon = answer.previousElementSibling.querySelector('i');
        if (answer.classList.contains('show')) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }
</script>
@endsection