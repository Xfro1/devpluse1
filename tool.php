<?php include 'includes/header.php'; ?>

<header class="header">
    <div class="header-title">
        <h1>AI Tools Hub</h1>
        <p>أفضل أدوات الذكاء الاصطناعي للمطورين والمصممين</p>
    </div>
    <div class="header-actions">
    <button class="add-btn" onclick="openToolModal()">
        <i class="fas fa-plus"></i> Add New Tool
    </button>
    
</div>
    <div class="search-box">
        <input type="text" placeholder="Search for tools..." id="toolSearch" onkeyup="searchTools()">
    </div>
</header>

<div class="categories">
    <button class="cat-btn active" onclick="filterTools('all', this)">All</button>
    <button class="cat-btn" onclick="filterTools('coding', this)">Coding</button>
    <button class="cat-btn" onclick="filterTools('design', this)">Design</button>
    <button class="cat-btn" onclick="filterTools('video', this)">Video</button>
    <button class="cat-btn" onclick="filterTools('writing', this)">Writing</button> </div>
<div class="tools-grid">
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-code"></i></div>
        <h3>GitHub Copilot</h3>
        <p>مساعد برمج ذكي يساعدك في كتابة الكود بشكل أسرع.</p>
        <a href="https://github.com/features/copilot" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-terminal"></i></div>
        <h3>Cursor</h3>
        <p>محرر كود مبني بالذكاء الاصطناعي لفهم المشاريع المعقدة.</p>
        <a href="https://www.cursor.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-database"></i></div>
        <h3>Blackbox AI</h3>
        <p>البحث عن الأكواد ونسخها من الفيديوهات والصور بسهولة.</p>
        <a href="https://www.blackbox.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-bug"></i></div>
        <h3>Tabnine</h3>
        <p>تكملة الكود التلقائية مع التركيز على الخصوصية والأمان.</p>
        <a href="https://www.tabnine.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-rocket"></i></div>
        <h3>Replit Agent</h3>
        <p>بناء تطبيقات كاملة من خلال الدردشة فقط وبسرعة خيالية.</p>
        <a href="https://replit.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="coding">
        <div class="tool-icon"><i class="fas fa-layer-group"></i></div>
        <h3>Sourcegraph Cody</h3>
        <p>مساعد ذكاء اصطناعي يقرأ ويفهم كامل مستودع الأكواد الخاص بك.</p>
        <a href="https://sourcegraph.com/cody" target="_blank" class="tool-link">Open Tool</a>
    </div>

    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-paint-brush"></i></div>
        <h3>Midjourney</h3>
        <p>توليد صور فنية مذهلة باستخدام الأوامر النصية.</p>
        <a href="https://www.midjourney.com" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
        <h3>Leonardo AI</h3>
        <p>إنشاء أصول فنية وتصاميم بدقة عالية وبأسلوب احترافي.</p>
        <a href="https://leonardo.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-clapperboard"></i></div>
        <h3>Adobe Firefly</h3>
        <p>توليد تأثيرات نصوص وصور مدمجة في حزمة Adobe.</p>
        <a href="https://www.adobe.com/sensei/generative-ai/firefly.html" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-bezier-curve"></i></div>
        <h3>Looka</h3>
        <p>تصميم شعارات (Logos) وهويات بصرية كاملة في دقائق.</p>
        <a href="https://looka.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-crop-simple"></i></div>
        <h3>ClipDrop</h3>
        <p>إزالة الخلفيات، تعديل الإضاءة، وتكبير الصور بذكاء خارق.</p>
        <a href="https://clipdrop.co/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="design">
        <div class="tool-icon"><i class="fas fa-palette"></i></div>
        <h3>Khroma</h3>
        <p>أداة ذكية لاختيار وتنسيق الألوان بناءً على ذوقك الشخصي.</p>
        <a href="https://khroma.co/" target="_blank" class="tool-link">Open Tool</a>
    </div>

    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-video"></i></div>
        <h3>HeyGen</h3>
        <p>إنشاء فيديوهات احترافية باستخدام الأفاتار والذكاء الاصطناعي.</p>
        <a href="https://www.heygen.com" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-film"></i></div>
        <h3>Pika Labs</h3>
        <p>تحويل الأفكار والنصوص إلى فيديوهات أنيميشن قصيرة.</p>
        <a href="https://pika.art/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-robot"></i></div>
        <h3>Sora (OpenAI)</h3>
        <p>مستقبل توليد الفيديو الواقعي من النصوص (نماذج تجريبية).</p>
        <a href="https://openai.com/sora" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-microphone-lines"></i></div>
        <h3>ElevenLabs</h3>
        <p>أفضل أداة لتحويل النصوص إلى تعليق صوتي واقعي جداً.</p>
        <a href="https://elevenlabs.io/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-scissors"></i></div>
        <h3>Descript</h3>
        <p>تحرير الفيديو عن طريق تعديل النص المكتوب بدلاً من التايملاين.</p>
        <a href="https://www.descript.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="video">
        <div class="tool-icon"><i class="fas fa-clapperboard"></i></div>
        <h3>Kaiber</h3>
        <p>تحويل الصور والفيديوهات إلى لوحات فنية متحركة مذهلة.</p>
        <a href="https://kaiber.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>

    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-message"></i></div>
        <h3>ChatGPT</h3>
        <p>الرفيق المثالي لحل المشاكل البرمجية وشرح الأكواد المعقدة.</p>
        <a href="https://chat.openai.com" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-brain"></i></div>
        <h3>Claude AI</h3>
        <p>نموذج لغوي متفوق في تحليل البيانات وكتابة التقارير الطويلة.</p>
        <a href="https://claude.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-search"></i></div>
        <h3>Perplexity</h3>
        <p>محرك بحث ذكي يعطيك الإجابات مع المصادر الموثوقة فوراً.</p>
        <a href="https://www.perplexity.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-pen-nib"></i></div>
        <h3>Jasper</h3>
        <p>مساعد كتابة متخصص في التسويق والمحتوى الإبداعي.</p>
        <a href="https://www.jasper.ai/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-spell-check"></i></div>
        <h3>Grammarly AI</h3>
        <p>تصحيح القواعد اللغوية وتحسين أسلوب الكتابة بشكل تفاعلي.</p>
        <a href="https://www.grammarly.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
    <div class="tool-card" data-category="writing">
        <div class="tool-icon"><i class="fas fa-quote-right"></i></div>
        <h3>QuillBot</h3>
        <p>إعادة صياغة الجمل والنصوص بأساليب مختلفة بذكاء.</p>
        <a href="https://quillbot.com/" target="_blank" class="tool-link">Open Tool</a>
    </div>
</div>
<div id="toolModal" class="modal">
    <div class="modal-content">
        <h3>Add New AI Tool</h3>
        <form id="addToolForm">
            <input type="text" id="newToolName" placeholder="Tool Name (e.g. Claude AI)" required>
            <textarea id="newToolDesc" placeholder="description..." style="width: 100%; height: 100px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; color: white; padding: 10px; margin-bottom: 15px;"></textarea>
            <input type="url" id="newToolLink" placeholder="Tool URL (https://...)" required>
            
            <select id="newToolCategory" required>
                <option value="" disabled selected>Select Category</option>
                <option value="coding">Coding</option>
                <option value="design">Design</option>
                <option value="video">Video</option>
                <option value="writing">Writing</option>
            </select>

            <div class="modal-btns">
                <button type="button" class="cancel-btn" onclick="closeToolModal()">Cancel</button>
                <button type="submit" class="save-btn">Save Tool</button>
            </div>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>