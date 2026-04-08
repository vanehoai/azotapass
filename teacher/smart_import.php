<?php 
require_once '../config/database.php';
require_once '../layout/header.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php"); exit();
}
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>

<div class="container mt-4 pb-5">
    <div class="card shadow-sm border-0 p-4 rounded-4">
        <h4 class="fw-bold text-primary mb-4">🚀 TỰ ĐỘNG TẠO ĐỀ & LƯU (BẢN QUÉT AI NÂNG CAO)</h4>
        
        <div class="alert alert-warning small shadow-sm border-start border-4 border-warning">
            <b>💡 Cải tiến thông minh:</b> Hệ thống tự động nhận diện câu hỏi (Câu 1, 1.), hỗ trợ câu hỏi dài nhiều dòng. Bỏ qua các dòng trống. Đáp án <b>In đậm</b>, <u>Gạch chân</u> hoặc <span style="font-weight:bold;">Tô đậm</span> đều được nhận diện là đáp án đúng!
        </div>

        <div class="row g-3 mb-4 p-3 bg-light rounded-3 border">
            <div class="col-md-8">
                <label class="form-label fw-bold small">1. Tên đề thi mới:</label>
                <input type="text" id="examTitle" class="form-control" placeholder="Ví dụ: Đề thi Lịch sử Đảng">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">2. Thời gian (phút):</label>
                <input type="number" id="examTime" class="form-control" value="60">
            </div>
            <div class="col-12 mt-3">
                <label class="form-label fw-bold small">3. Chọn file Word (.docx):</label>
                <input type="file" id="uploadDocx" class="form-control" accept=".docx">
            </div>
        </div>

        <button onclick="parseDocx()" class="btn btn-success w-100 fw-bold py-3 shadow mb-3">
            <i class="bi bi-magic"></i> PHÂN TÍCH FILE WORD (AI SCAN)
        </button>

        <div id="progressBox" class="d-none border rounded p-3 mb-4 bg-light text-center">
            <div class="progress mb-2" style="height: 25px;">
                <div id="progressBar" class="progress-bar bg-primary progress-bar-striped progress-bar-animated" style="width: 0%;">0%</div>
            </div>
            <span id="statusText" class="small fw-bold text-primary">Đang chuẩn bị...</span>
        </div>

        <div id="previewArea"></div>
    </div>
</div>

<script>
var globalQuestions = []; 

function parseDocx() {
    var title = document.getElementById('examTitle').value;
    var fileInput = document.getElementById('uploadDocx');
    
    if (!title) return alert("Bạn chưa nhập tên đề thi!");
    if (!fileInput.files[0]) return alert("Bạn chưa chọn file Word!");

    document.getElementById('previewArea').innerHTML = "<div class='alert alert-info fw-bold text-center spinner-border-sm'>Đang phân tích ngữ cảnh file Word...</div>";
    
    var reader = new FileReader();
    reader.onload = function(e) {
        // Cấu hình Mammoth để không bỏ qua các style cơ bản
        mammoth.convertToHtml({arrayBuffer: e.target.result}).then(function(result) {
            processContent(result.value); 
        }).catch(function(err){
            alert("Lỗi đọc file: " + err.message);
        });
    };
    reader.readAsArrayBuffer(fileInput.files[0]);
}

function processContent(html) {
    // 1. CHỐNG MẤT ĐÁP ÁN: Đánh dấu các thẻ in đậm/gạch chân bằng Marker riêng trước khi bóc tách Text
    html = html.replace(/<(b|strong)[^>]*>(.*?)<\/\1>/gi, "[[TRUE_ANS]]$2[[/TRUE_ANS]]");
    html = html.replace(/<u[^>]*>(.*?)<\/u>/gi, "[[TRUE_ANS]]$1[[/TRUE_ANS]]");
    html = html.replace(/<span[^>]*style="[^"]*font-weight:\s*bold[^"]*"[^>]*>(.*?)<\/span>/gi, "[[TRUE_ANS]]$1[[/TRUE_ANS]]");

    // Thay thế <br> thành thẻ <p> để ngắt dòng triệt để
    html = html.replace(/<br\s*\/?>/gi, '</p><p>');
    
    var tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;
    
    // Lấy mọi khối văn bản
    var elements = tempDiv.querySelectorAll('p, li, h1, h2, h3, h4, h5, h6, div');
    var lines = [];

    // Làm sạch và lọc các dòng rỗng
    elements.forEach(function(el) {
        var text = el.innerText || el.textContent;
        text = text.trim();
        if (text.length > 0) {
            lines.push({
                raw: text,
                isCorrect: text.includes('[[TRUE_ANS]]'),
                clean: text.replace(/\[\[TRUE_ANS\]\]/g, "").replace(/\[\[\/TRUE_ANS\]\]/g, "").trim()
            });
        }
    });

    globalQuestions = [];
    var currentQ = null;
    var optLabels = ['a', 'b', 'c', 'd'];

    // Regex thông minh nhận diện Câu và Đáp án
    var qRegex = /^(Câu\s*\d+|Bài\s*\d+|\d+)[\.\:\)\-]\s*(.*)/i;
    var optRegex = /^([A-D])[\.\:\)\-]\s*(.*)/i;

    // 2. PHÂN TÍCH NGỮ CẢNH (STATE MACHINE)
    for (var i = 0; i < lines.length; i++) {
        var lineObj = lines[i];
        var cleanText = lineObj.clean;
        var isCorrect = lineObj.isCorrect;

        var qMatch = cleanText.match(qRegex);
        var optMatch = cleanText.match(optRegex);

        if (qMatch) {
            // Đẩy câu hỏi trước đó vào mảng nếu đã hoàn thiện
            if (currentQ && currentQ.q) {
                globalQuestions.push(currentQ);
            }
            // Khởi tạo block câu hỏi mới
            currentQ = {
                q: qMatch[2] || cleanText, // Nếu regex bắt thiếu, lấy cả câu
                a: "", b: "", c: "", d: "", ans: "",
                optCount: 0
            };
        } 
        else if (optMatch && currentQ) {
            // Nhận diện dòng có prefix rõ ràng (A. B. C. D.)
            var label = optMatch[1].toLowerCase(); 
            var content = optMatch[2] || cleanText;

            if (optLabels.includes(label)) {
                currentQ[label] = content;
                currentQ.optCount = optLabels.indexOf(label) + 1; // Đồng bộ tiến độ
                if (isCorrect) currentQ.ans = label.toUpperCase();
            }
        } 
        else {
            // Xử lý các dòng không có tiền tố (Prefix-less)
            if (currentQ) {
                if (currentQ.optCount === 0) {
                    // Đang ở khu vực câu hỏi (câu hỏi nhiều dòng, đoạn văn dài)
                    currentQ.q += "\n" + cleanText;
                } else if (currentQ.optCount < 4) {
                    // File Word bị Auto-numbering, mất chữ A, B, C, D -> Tự động nhét vào slot trống
                    var currentLabel = optLabels[currentQ.optCount];
                    currentQ[currentLabel] = cleanText;
                    if (isCorrect) currentQ.ans = currentLabel.toUpperCase();
                    currentQ.optCount++;
                } else {
                    // Dòng rớt của đáp án D (Đáp án D rất dài bị xuống dòng)
                    currentQ['d'] += "\n" + cleanText;
                    if (isCorrect && !currentQ.ans) currentQ.ans = "D";
                }
            } else {
                // Rớt vào đây khi văn bản ngay từ dòng số 1 đã không có chữ "Câu X:"
                currentQ = {
                    q: cleanText,
                    a: "", b: "", c: "", d: "", ans: "",
                    optCount: 0
                };
            }
        }
    }
    
    // Lưu lại câu cuối cùng đang xử lý dở
    if (currentQ && currentQ.q && (currentQ.a || currentQ.b)) {
        globalQuestions.push(currentQ);
    }
    
    renderPreview();
}

function renderPreview() {
    var preview = document.getElementById('previewArea');
    
    // Lọc bỏ các phần tử ảo do thuật toán bắt nhầm (không có đáp án A)
    globalQuestions = globalQuestions.filter(q => q.a !== "");

    if(globalQuestions.length === 0) {
        preview.innerHTML = "<div class='alert alert-danger shadow-sm fw-bold'>⚠ Lỗi: Không thể nhận diện được cấu trúc bộ câu hỏi. Vui lòng kiểm tra lại file Word!</div>";
        return;
    }

    var html = '<button onclick="createAndSave()" class="btn btn-primary w-100 py-3 fw-bold mb-4 shadow text-uppercase fs-5">Lưu ' + globalQuestions.length + ' câu vào Database</button>';
    
    globalQuestions.forEach(function(q, i) {
        var border = q.ans ? 'border-success' : 'border-danger';
        html += '<div class="card p-3 mb-3 border-start border-4 ' + border + ' shadow-sm text-break">';
        
        // Hiển thị câu hỏi (được phép nhiều dòng)
        html += '<div class="mb-2 text-dark" style="white-space: pre-wrap;"><b>Câu ' + (i+1) + ': </b>' + q.q + '</div>';
        
        // Hiển thị đáp án
        html += '<div class="text-secondary ps-3"><b class="text-dark">A.</b> ' + (q.a || '---') + '</div>';
        html += '<div class="text-secondary ps-3"><b class="text-dark">B.</b> ' + (q.b || '---') + '</div>';
        html += '<div class="text-secondary ps-3"><b class="text-dark">C.</b> ' + (q.c || '---') + '</div>';
        html += '<div class="text-secondary ps-3"><b class="text-dark">D.</b> ' + (q.d || '---') + '</div>';
        
        // Cảnh báo đáp án
        if(q.ans) {
            html += '<div class="mt-2 text-success fw-bold p-2 bg-success bg-opacity-10 rounded">✔ Đáp án đúng nhận diện: ' + q.ans + '</div>';
        } else {
            html += '<div class="mt-2 text-danger fw-bold p-2 bg-danger bg-opacity-10 rounded">⚠ Chưa tìm thấy đáp án đúng (Sẽ tự động gán A)</div>';
        }
        
        html += '</div>';
    });
    preview.innerHTML = html;
}

async function createAndSave() {
    var title = document.getElementById('examTitle').value;
    var time = document.getElementById('examTime').value;
    document.getElementById('progressBox').classList.remove('d-none');
    var bar = document.getElementById('progressBar');
    var status = document.getElementById('statusText');

    try {
        status.innerText = "Đang tạo mã đề thi...";
        let resExam = await fetch('api_create_exam.php', { 
            method: 'POST', 
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, 
            body: `title=${encodeURIComponent(title)}&time=${time}` 
        });
        
        let examData = await resExam.json();
        
        if (examData.success) {
            var new_id = examData.id;
            var successCount = 0;

            // Xử lý nạp tuần tự từng câu hỏi vào CSDL
            for (var i = 0; i < globalQuestions.length; i++) {
                var q = globalQuestions[i];
                var params = new URLSearchParams();
                params.append('exam_id', new_id);
                params.append('q', q.q); 
                params.append('a', q.a); 
                params.append('b', q.b); 
                params.append('c', q.c); 
                params.append('d', q.d); 
                params.append('ans', q.ans || "A"); // Mặc định A nếu chưa có

                let resQ = await fetch('process_single_question.php', { 
                    method: 'POST', 
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, 
                    body: params 
                });
                
                let qData = await resQ.json();
                
                if (qData.success) {
                    successCount++;
                    var pct = Math.round((successCount / globalQuestions.length) * 100);
                    bar.style.width = pct + "%";
                    bar.innerText = pct + "%";
                    status.innerText = `Đang đồng bộ ${successCount}/${globalQuestions.length} câu...`;
                } else {
                    alert("Lỗi SQL tại câu " + (i+1) + ": " + qData.error);
                    return; 
                }
                await new Promise(r => setTimeout(r, 80)); // Rate limit nghỉ 80ms để tránh sập Hosting
            }
            alert("🎉 ĐÃ HOÀN TẤT! Nạp thành công " + successCount + " câu hỏi.");
            window.location.href = "dashboard.php";
        } else {
            alert("Không thể khởi tạo mã đề. Vui lòng thử lại!");
        }
    } catch (e) { 
        alert("Lỗi kết nối mạng hoặc server không phản hồi."); 
    }
}
</script>

<?php require_once '../layout/footer.php'; ?>