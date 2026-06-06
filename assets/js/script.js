document.addEventListener('DOMContentLoaded', function() {
    // Đăng ký sự kiện DOMContentLoaded để chạy JS sau khi DOM tải xong.
    // Thiết lập hàm gọi lại để khởi tạo các tính năng động.

    var navbar = document.getElementById('navbar');
    // Tìm phần tử thanh điều hướng bằng thuộc tính ID là 'navbar'.
    // Gán đối tượng tìm được vào biến navbar để thay đổi CSS sau này.

    window.addEventListener('scroll', function() {
    // Đăng ký lắng nghe sự kiện cuộn trang (scroll) trên cửa sổ window.
    // Chạy hàm xử lý ẩn danh mỗi khi người dùng cuộn trang web.

        if (window.scrollY > 50) {
        // Kiểm tra xem vị trí cuộn dọc trang có lớn hơn 50px hay không.
        // Xác định điều kiện để thay đổi trạng thái của thanh điều hướng.

            navbar.classList.add('scrolled');
            // Thêm lớp CSS 'scrolled' vào danh sách lớp của navbar.
            // Làm thay đổi màu nền hoặc bóng đổ khi cuộn trang xuống.

        } else {
        // Trường hợp ngược lại khi vị trí cuộn trang nhỏ hơn 50px.
        // Xử lý khi người dùng cuộn ngược về đầu trang.

            navbar.classList.remove('scrolled');
            // Loại bỏ lớp CSS 'scrolled' khỏi danh sách lớp của navbar.
            // Khôi phục giao diện trong suốt mặc định của thanh điều hướng.

        }
        // Kết thúc kiểm tra điều kiện vị trí cuộn trang.

    });
    // Kết thúc đăng ký lắng nghe sự kiện cuộn trang.

    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    // Tìm các liên kết 'nav-link' trong thanh điều hướng 'navbar-nav'.
    // Lưu danh sách tìm được vào hằng số navLinks để gán sự kiện.

    const menuToggle = document.getElementById('navbarNav');
    // Tìm phần tử menu thu gọn bằng ID là 'navbarNav'.
    // Gán vào hằng số menuToggle để điều khiển đóng/mở menu.

    const bsCollapse = new bootstrap.Collapse(menuToggle, {toggle: false});
    // Khởi tạo đối tượng Collapse của Bootstrap cho menuToggle.
    // Cấu hình toggle là false để không tự động kích hoạt đóng mở ngay.

    navLinks.forEach((l) => {
    // Duyệt qua từng liên kết trong danh sách liên kết navLinks.
    // Thực thi hàm mũi tên với tham số l là liên kết hiện tại.

        l.addEventListener('click', () => {
        // Gán bộ lắng nghe sự kiện click cho liên kết hiện tại.
        // Chạy mã xử lý khi người dùng nhấp chọn liên kết này.

            if (menuToggle.classList.contains('show')) {
            // Kiểm tra xem menuToggle có đang chứa lớp hiển thị 'show'.
            // Xác định xem menu có đang mở trên thiết bị di động không.

                bsCollapse.toggle();
                // Kích hoạt đóng menu thông qua phương thức toggle().
                // Thu gọn menu lại để màn hình thông thoáng hơn.

            }
            // Kết thúc kiểm tra trạng thái hiển thị của menu.

        });
        // Kết thúc gán sự kiện click cho liên kết cụ thể.

    });
    // Kết thúc vòng lặp tự động đóng menu cho tất cả các link.

    const counters = document.querySelectorAll('.counter');
    // Tìm tất cả các phần tử chứa lớp CSS là 'counter' trên trang.
    // Trả về danh sách ô hiển thị số liệu thống kê để tạo hiệu ứng.

    const speed = 200; // Tốc độ chạy
    // Định nghĩa hằng số tốc độ chạy của hiệu ứng đếm số là 200.
    // Dùng làm mốc chia để tính lượng tăng số trong mỗi chu kỳ.

    counters.forEach(counter => {
    // Lặp qua từng phần tử hiển thị bộ đếm số trong danh sách.
    // Thiết lập hiệu ứng tăng số động độc lập cho từng ô.

        const updateCount = () => {
        // Khai báo hàm updateCount để cập nhật số đếm tăng dần.
        // Tự gọi lại đệ quy để tăng dần giá trị tới đích.

            const target = +counter.getAttribute('data-target');
            // Lấy giá trị thuộc tính 'data-target' và ép sang kiểu số.
            // Con số mục tiêu cuối cùng cần hiển thị trên giao diện.

            const count = +counter.innerText.replace(/\./g, '');
            // Lấy số hiện tại, xóa dấu chấm phân cách rồi ép kiểu số.
            // Giá trị số hiện thời đang hiển thị trên màn hình.

            const inc = target / speed;
            // Tính lượng tăng số cho mỗi bước dựa trên tốc độ đã định.
            // Giúp số chạy mượt mà và đồng bộ thời gian hoàn thành.

            if (count < target) {
            // Kiểm tra xem giá trị hiện thời có nhỏ hơn mục tiêu không.
            // Nếu nhỏ hơn, tiếp tục tăng số và cập nhật giao diện.

                const nextVal = Math.ceil(count + inc);
                // Tính giá trị tiếp theo bằng cách làm tròn lên lượng tăng.
                // Giá trị mới sẽ lớn hơn giá trị cũ và tiệm cận mục tiêu.

                counter.innerText = new Intl.NumberFormat('vi-VN')
                    .format(nextVal);
                // Định dạng giá trị mới theo chuẩn số của Việt Nam.
                // Gán chuỗi số đã định dạng vào thuộc tính hiển thị.

                setTimeout(updateCount, 15);
                // Lên lịch chạy lại hàm updateCount sau 15ms qua setTimeout.
                // Tạo hiệu ứng chuyển động tăng số mượt mà liên tục.

            } else {
            // Nhánh xử lý khi giá trị đếm đã đạt hoặc vượt mục tiêu.
            // Dùng để dừng hiệu ứng và hiển thị số đích chính xác.

                counter.innerText = new Intl.NumberFormat('vi-VN')
                    .format(target);
                // Định dạng con số mục tiêu cuối cùng theo chuẩn vi-VN.
                // Thực hiện định dạng cho giá trị mục tiêu đã định.

            }
            // Kết thúc kiểm tra so sánh giá trị hiện tại với đích.

        };
        // Kết thúc định nghĩa hàm cập nhật số đếm updateCount.

        const observer = new IntersectionObserver((entries) => {
        // Khởi tạo đối tượng giám sát IntersectionObserver.
        // Lắng nghe trạng thái phần tử đi vào hoặc ra khỏi khung nhìn.

            if (entries[0].isIntersecting) {
            // Kiểm tra phần tử đầu tiên có trong khung nhìn không.
            // Chỉ kích hoạt hiệu ứng chạy số khi người dùng cuộn đến.

                updateCount();
                // Gọi hàm updateCount lần đầu tiên để kích hoạt hiệu ứng.
                // Số liệu thống kê bắt đầu tăng dần từ 0 lên mục tiêu.

                observer.disconnect();
                // Ngắt kết nối giám sát observer của phần tử hiện tại.
                // Tránh chạy lại hiệu ứng không cần thiết khi cuộn trang.

            }
            // Kết thúc khối điều kiện kiểm tra phần tử trong khung nhìn.

        });
        // Kết thúc định nghĩa đối tượng giám sát IntersectionObserver.

        observer.observe(counter);
        // Bắt đầu thực hiện theo dõi vị trí hiển thị của counter.
        // Đăng ký phần tử counter hiện thời vào bộ giám sát.

    });
    // Kết thúc vòng lặp thiết lập hiệu ứng cho các bộ đếm.

    const filterButtons = document.querySelectorAll('.filter-buttons button');
    // Tìm tất cả các thẻ button trong khối chọn bộ lọc dự án.
    // Lưu danh sách các nút lọc danh mục vào hằng số filterButtons.

    let projectItems = Array.from(
        document.querySelectorAll('.project-item')
    );
    // Chuyển đổi danh sách nút/phần tử tìm được thành một mảng thực sự.
    // Việc này giúp sử dụng được các hàm mảng như filter hay slice.
    // Tìm tất cả các thẻ dự án có lớp CSS là '.project-item'.
    // Lấy toàn bộ các hộp chứa dự án đang hiện diện trên trang.

    window.refreshProjectGrid = function() {
        projectItems = Array.from(document.querySelectorAll('.project-item'));
        renderProjects();
    };

    const loadMoreBtn = document.getElementById('load-more-btn');
    // Tìm phần tử nút "Xem thêm" bằng thuộc tính ID 'load-more-btn'.
    // Lưu tham chiếu nút vào hằng số loadMoreBtn để xử lý sự kiện.

    let currentFilter = 'all';
    // Khai báo biến lưu trữ mã danh mục lọc hiện thời, mặc định 'all'.
    // Giá trị này sẽ thay đổi khi người dùng chọn nút lọc danh mục.

    let visibleCount = 6;
    // Khai báo biến số lượng dự án hiển thị tối đa lúc đầu là 6.
    // Số lượng này tăng lên khi người dùng nhấn nút "Xem thêm".

    function renderProjects() {
    // Định nghĩa hàm renderProjects phụ trách vẽ/hiển thị các dự án.
    // Ẩn hoặc hiển thị dự án dựa trên bộ lọc và số lượng giới hạn.

        if (projectItems.length === 0) return;
        // Kiểm tra xem danh sách các thẻ dự án có rỗng hay không.
        // Nếu không có dự án nào, dừng thực thi hàm ngay lập tức.

        let matchedItems = projectItems.filter(item => {
        // Lọc ra các dự án phù hợp với bộ lọc danh mục đang chọn.
        // Sử dụng hàm filter để tạo mảng mới thỏa mãn điều kiện.

            return currentFilter === 'all' ||
                item.getAttribute('data-category') === currentFilter;
            // Điều kiện khớp nếu bộ lọc hiện thời là tất cả ('all').
            // Hoặc kết quả phép so sánh danh mục của thẻ khớp bộ lọc.
            // Lấy giá trị thuộc tính danh mục từ 'data-category'.
            // So sánh trực tiếp thuộc tính đó với bộ lọc hiện tại.

        });
        // Kết thúc hàm lọc và lưu danh sách khớp vào matchedItems.

        projectItems.forEach(item => {
        // Duyệt qua toàn bộ danh sách dự án ban đầu trên giao diện.
        // Tiến hành ẩn tạm thời tất cả các dự án trước khi lọc.

            item.style.display = 'none';
            // Thiết lập thuộc tính CSS display của dự án thành 'none'.
            // Đảm bảo dự án biến mất và không chiếm diện tích hiển thị.

            item.classList.remove('d-block');
            // Xóa bỏ lớp hiển thị 'd-block' (nếu có) khỏi phần tử.
            // Đảm bảo cấu hình ẩn hiển thị nhất quán trên Bootstrap.

        });
        // Kết thúc vòng lặp ẩn tất cả các phần tử dự án.

        let itemsToShow = matchedItems.slice(0, visibleCount);
        // Cắt mảng lấy số lượng dự án từ 0 đến mức hiển thị tối đa.
        // Giới hạn số lượng thẻ sẽ được trình diễn ra giao diện.

        itemsToShow.forEach(item => {
        // Duyệt qua các dự án thỏa mãn điều kiện và nằm trong giới hạn.
        // Thiết lập hiển thị kèm hiệu ứng chuyển động xuất hiện.

            item.style.display = 'block';
            // Đặt display thành 'block' để hiển thị dự án ra màn hình.
            // Thẻ dự án sẽ xuất hiện trở lại trên lưới giao diện.

            item.style.animation = 'fadeInUp 0.5s ease';
            // Thiết lập hiệu ứng CSS animation fadeInUp kéo dài 0.5s.
            // Tạo cảm giác trượt mượt mà từ dưới lên khi xuất hiện.

        });
        // Kết thúc vòng lặp thiết lập hiển thị các thẻ dự án lọc.

        if (loadMoreBtn) {
        // Kiểm tra xem nút "Xem thêm" có tồn tại trên trang không.
        // Phòng ngừa lỗi Javascript ở các trang không có nút này.

            if (matchedItems.length > visibleCount) {
            // Kiểm tra tổng số dự án khớp có nhiều hơn số lượng hiển thị.
            // Điều kiện để xác định có cần hiển thị nút xem thêm hay không.

                loadMoreBtn.style.display = 'inline-block';
                // Đặt hiển thị nút Xem thêm là 'inline-block' để hiển thị.
                // Cho phép người dùng nhấp chuột vào để tải thêm dự án.

            } else {
            // Trường hợp toàn bộ dự án khớp đã được hiển thị hết sạch.
            // Không còn phần tử nào bị ẩn để hiển thị thêm.

                loadMoreBtn.style.display = 'none';
                // Đặt display của nút thành 'none' để ẩn nút đi.
                // Tránh hiển thị nút khi không còn dữ liệu tải thêm.

            }
            // Kết thúc khối điều kiện ẩn/hiện nút Xem thêm.

        }
        // Kết thúc kiểm tra sự hiện diện của nút Xem thêm.

    }
    // Kết thúc định nghĩa hàm hiển thị dự án renderProjects.

    if (filterButtons.length > 0 && projectItems.length > 0) {
    // Kiểm tra xem có nút lọc danh mục và thẻ dự án trên trang không.
    // Đảm bảo chỉ khởi tạo các sự kiện lọc khi giao diện sẵn sàng.

        renderProjects();
        // Thực hiện hiển thị danh sách dự án mặc định ban đầu.
        // Áp dụng bộ lọc mặc định 'all' và tải 6 dự án đầu tiên.

        filterButtons.forEach(button => {
        // Duyệt qua từng nút lọc trong danh sách nút điều hướng.
        // Thiết lập sự kiện click thay đổi bộ lọc cho mỗi nút.

            button.addEventListener('click', () => {
            // Đăng ký lắng nghe sự kiện click trên nút hiện tại.
            // Chạy khối lệnh lọc dự án khi người dùng nhấp chọn.

                filterButtons.forEach(btn => {
                // Duyệt qua tất cả các nút lọc để khôi phục giao diện.
                // Đưa toàn bộ các nút khác về trạng thái mặc định.

                    btn.classList.remove('active', 'btn-dark');
                    // Xóa các lớp 'active' và 'btn-dark' của trạng thái cũ.
                    // Loại bỏ màu sắc làm nổi bật nút được chọn trước.

                    btn.classList.add('btn-outline-secondary', 'bg-white');
                    // Thêm lớp viền xám và nền trắng cho nút lọc bình thường.
                    // Khôi phục giao diện nút như khi chưa được click.

                });
                // Kết thúc vòng lặp khôi phục giao diện các nút lọc.

                button.classList.add('active', 'btn-dark');
                // Thêm lớp CSS 'active' và 'btn-dark' cho nút vừa chọn.
                // Làm nổi bật nút danh mục đang được người dùng nhấn.

                button.classList.remove('btn-outline-secondary', 'bg-white');
                // Loại bỏ lớp viền xám và nền trắng khỏi nút đang chọn.
                // Đảm bảo không chồng chéo lớp CSS giao diện trên nút.

                currentFilter = button.getAttribute('data-filter');
                // Lấy giá trị thuộc tính lọc 'data-filter' của nút nhấn.
                // Cập nhật giá trị bộ lọc danh mục cho currentFilter.

                visibleCount = 6;
                // Đặt lại số dự án hiển thị tối đa về mức mặc định 6.
                // Đảm bảo khi đổi bộ lọc thì số lượng dự án hiển thị reset.

                renderProjects();
                // Gọi lại hàm hiển thị dự án để tải lại danh sách mới.
                // Thực thi lọc và hiển thị theo bộ lọc vừa cập nhật.

            });
            // Kết thúc bộ lắng nghe sự kiện click của nút lọc hiện tại.

        });
        // Kết thúc vòng lặp gắn sự kiện cho các nút lọc danh mục.

        if (loadMoreBtn) {
        // Kiểm tra xem nút "Xem thêm" có tồn tại trên trang hay không.
        // Đảm bảo an toàn không xảy ra lỗi khi gán sự kiện click.

            loadMoreBtn.addEventListener('click', (e) => {
            // Đăng ký lắng nghe sự kiện click cho nút "Xem thêm".
            // Tham số e dùng để can thiệp hành vi mặc định sự kiện.

                e.preventDefault();
                // Ngăn chặn trình duyệt thực hiện hành vi mặc định thẻ.
                // Giúp không bị nhảy trang hoặc tải lại trang khi click.

                visibleCount += 6;
                // Cộng thêm 6 đơn vị vào số lượng hiển thị tối đa.
                // Mở rộng giới hạn để hiển thị tiếp các thẻ dự án ẩn.

                renderProjects();
                // Gọi hàm hiển thị để tải thêm các dự án lên màn hình.
                // Áp dụng số lượng tối đa mới để mở rộng hiển thị.

            });
            // Kết thúc đăng ký sự kiện click cho nút Xem thêm.

        }
        // Kết thúc khối kiểm tra sự hiện diện của nút Xem thêm.

    }
    // Kết thúc khối điều kiện khởi tạo bộ lọc và xem thêm.

    const amountButtons = document.querySelectorAll('.btn-amount');
    // Tìm các nút chọn nhanh số tiền quyên góp có lớp '.btn-amount'.
    // Lưu danh sách nút chọn nhanh tiền vào hằng số amountButtons.

    const amountInput = document.getElementById('donationAmount');
    // Tìm ô nhập liệu số tiền quyên góp bằng ID 'donationAmount'.
    // Lưu tham chiếu để gán giá trị tiền quyên góp tương ứng.

    amountButtons.forEach(button => {
    // Duyệt qua từng nút chọn số tiền nhanh trong danh sách.
    // Gán hành vi xử lý sự kiện khi người dùng chọn nút đó.

        button.addEventListener('click', function() {
        // Lắng nghe sự kiện click của nút chọn tiền nhanh hiện tại.
        // Chạy hàm khi người dùng click chọn một mốc tiền nhanh.

            amountButtons.forEach(btn => btn.classList.remove('active'));
            // Duyệt qua danh sách để gỡ lớp 'active' khỏi mọi nút.
            // Đảm bảo chỉ có duy nhất nút được click hiển thị kích hoạt.

            this.classList.add('active');
            // Thêm lớp 'active' để hiển thị trạng thái chọn của nút.
            // Thay đổi giao diện làm nổi bật nút tiền vừa click.

            const amount = this.getAttribute('data-amount');
            // Đọc giá trị số tiền từ thuộc tính dữ liệu 'data-amount'.
            // Lấy con số thô nguyên bản không chứa ký tự phân tách.

            amountInput.value = formatCurrency(amount);
            // Định dạng tiền bằng formatCurrency rồi gán vào ô nhập.
            // Giúp hiển thị tiền có phân cách hàng nghìn rõ ràng.

        });
        // Kết thúc đăng ký sự kiện click của nút chọn tiền nhanh.

    });
    // Kết thúc vòng lặp gán sự kiện cho các nút chọn nhanh tiền.

    if(amountInput) {
    // Kiểm tra xem ô nhập liệu số tiền quyên góp có tồn tại không.
    // Đảm bảo an toàn, tránh lỗi JavaScript trên trang khác.

        amountInput.addEventListener('input', function(e) {
        // Lắng nghe sự kiện nhập dữ liệu 'input' của ô nhập tiền.
        // Hàm tự động xử lý định dạng khi người dùng gõ số vào.

            amountButtons.forEach(btn => btn.classList.remove('active'));
            // Hủy trạng thái hoạt động 'active' của mọi nút tiền nhanh.
            // Báo hiệu số tiền đang được nhập thủ công tự do.

            let value = this.value.replace(/\D/g, '');
            // Dùng regex thay thế toàn bộ ký tự không phải số thành rỗng.
            // Lấy chuỗi số thô nguyên bản để tiến hành định dạng.

            if (value !== '') {
            // Kiểm tra xem chuỗi số thô nhập vào có khác rỗng không.
            // Tránh lỗi định dạng và gán giá trị khi ô nhập trống.

                this.value = formatCurrency(value);
                // Định dạng chuỗi số thô và gán ngược lại ô nhập tiền.
                // Tự động phân cách hàng nghìn khi người dùng gõ phím.

            }
            // Kết thúc khối điều kiện kiểm tra chuỗi số không rỗng.

        });
        // Kết thúc đăng ký sự kiện input của ô nhập tiền.

    }
    // Kết thúc kiểm tra sự hiện diện của ô nhập tiền.

    function formatCurrency(number) {
    // Định nghĩa hàm formatCurrency để định dạng số tiền.
    // Nhận đầu vào là một số và trả về chuỗi định dạng đẹp.

        return new Intl.NumberFormat('vi-VN').format(number);
        // Sử dụng Intl.NumberFormat chuẩn ngôn ngữ tiếng Việt.
        // Trả về số tiền có dấu chấm phân cách hàng nghìn chuẩn.

    }
    // Kết thúc định nghĩa hàm định dạng tiền tệ formatCurrency.

    const anonymousCheckbox = document.getElementById('isAnonymous');
    // Tìm checkbox xác nhận quyên góp ẩn danh qua ID 'isAnonymous'.
    // Gán vào hằng số anonymousCheckbox để bắt sự kiện thay đổi.

    const nameInput = document.getElementById('donorName');
    // Tìm ô nhập tên nhà hảo tâm trên form qua ID 'donorName'.
    // Lưu tham chiếu để ẩn/hiện hoặc vô hiệu hóa ô khi ẩn danh.

    if(anonymousCheckbox && nameInput) {
    // Kiểm tra xem cả checkbox ẩn danh và ô nhập tên có hiện diện không.
    // Đảm bảo tính năng chỉ khởi chạy khi giao diện có đủ hai ô này.

        anonymousCheckbox.addEventListener('change', function() {
        // Đăng ký lắng nghe sự kiện thay đổi trạng thái của checkbox.
        // Thực thi hàm khi người dùng tick hoặc bỏ chọn ẩn danh.

            if (this.checked) {
            // Kiểm tra xem checkbox ẩn danh hiện tại có được chọn không.
            // Xử lý khi nhà quyên góp không muốn công khai tên tuổi.

                nameInput.value = '';
                // Xóa sạch nội dung họ tên đã điền trước đó trong ô.
                // Đảm bảo không lưu tên khi đã đăng ký ẩn danh.

                nameInput.disabled = true;
                // Vô hiệu hóa ô nhập tên, làm mờ đi ngăn tương tác gõ.
                // Biểu thị ô này không khả dụng trong trạng thái ẩn danh.

                nameInput.placeholder = 'Ẩn danh';
                // Đặt gợi ý placeholder của ô nhập tên thành 'Ẩn danh'.
                // Hiển thị nhãn ẩn danh rõ ràng cho người dùng biết.

            } else {
            // Nhánh xử lý khi người dùng bỏ tick chọn checkbox ẩn danh.
            // Nhà hảo tâm mong muốn hiển thị tên thật công khai.

                nameInput.disabled = false;
                // Kích hoạt lại ô nhập tên cho phép người dùng gõ chữ.
                // Mở khóa trường nhập họ tên của nhà hảo tâm.

                nameInput.placeholder = 'Họ và tên';
                // Đặt placeholder gợi ý trở lại thành 'Họ và tên'.
                // Nhắc nhở người dùng nhập họ tên của mình vào form.

            }
            // Kết thúc khối kiểm tra trạng thái của checkbox ẩn danh.

        });
        // Kết thúc đăng ký lắng nghe sự kiện change trên checkbox.

    }
    // Kết thúc khối kiểm tra checkbox ẩn danh và ô nhập tên.

    const alerts = document.querySelectorAll('.custom-alert');
    // Tìm tất cả các thông báo hiển thị trên trang có lớp này.
    // Lưu danh sách tìm được vào hằng số alerts để hẹn giờ đóng.

    alerts.forEach(alert => {
    // Duyệt qua từng thông báo đang hiển thị trên giao diện.
    // Thiết lập hành vi tự đóng sau 5 giây cho từng thông báo.

        setTimeout(() => {
        // Sử dụng hàm setTimeout để lên lịch chạy tác vụ sau 5 giây.
        // Trì hoãn việc tắt thông báo để người dùng kịp đọc.

            const bsAlert = new bootstrap.Alert(alert);
            // Khởi tạo đối tượng Alert của Bootstrap cho thông báo.
            // Cho phép sử dụng các phương thức điều khiển có sẵn.

            bsAlert.close();
            // Gọi hàm close() để đóng thông báo và gỡ khỏi giao diện.
            // Tự động gỡ bỏ thông báo mượt mà bằng hiệu ứng có sẵn.

        }, 5000);
        // Giá trị thời gian trễ là 5000 mili giây (tức 5 giây).

    });
    // Kết thúc vòng lặp thiết lập tự động tắt cho các thông báo.

    const projectDetailsModal = document
        .getElementById('project-details-modal');
    // Tìm phần tử modal hiển thị chi tiết dự án trên trang.
    // Lưu đối tượng modal tìm được vào hằng số để gán sự kiện.
    // Sử dụng ID 'project-details-modal' để định vị hộp thoại.
    // Lấy đúng hộp thoại hiển thị thông tin chi tiết dự án.

    if (projectDetailsModal) {
    // Kiểm tra sự hiện diện của modal chi tiết dự án trên trang.
    // Đảm bảo không xảy ra lỗi script khi chạy ở trang không có.

        projectDetailsModal.addEventListener(
            'show.bs.modal',
            function (event) {
            // Đăng ký lắng nghe sự kiện trên đối tượng modal chi tiết.
            // Gán hàm xử lý cho sự kiện mở modal để nạp dữ liệu.
            // Sự kiện 'show.bs.modal' của Bootstrap khi sắp hiển thị.
            // Cho phép chuẩn bị dữ liệu trước khi hộp thoại mở hẳn.
            // Định nghĩa hàm callback nhận tham số event sự kiện.
            // Tham số event dùng lấy ra nút kích hoạt mở modal.

            const button = event.relatedTarget;
            // Lấy nút hoặc thẻ liên kết đã kích hoạt mở modal này.
            // Đối tượng chứa các thuộc tính data lưu trữ thông tin.

            const id = button.getAttribute('data-id');
            // Lấy mã ID của chiến dịch từ thuộc tính 'data-id'.
            // Xác định chính xác dự án nào đang được xem chi tiết.

            const title = button.getAttribute('data-title');
            // Lấy tiêu đề dự án từ thuộc tính dữ liệu 'data-title'.
            // Lấy tên đầy đủ của dự án để đưa lên phần đầu modal.

            const org = button.getAttribute('data-org');
            // Lấy tên tổ chức thực hiện từ thuộc tính 'data-org'.
            // Hiển thị thông tin đơn vị chủ trì dự án quyên góp.

            const orgLogo = button.getAttribute('data-orglogo');
            // Lấy đường dẫn ảnh logo tổ chức từ 'data-orglogo'.
            // Dùng để nạp hình ảnh logo của tổ chức vào hộp thoại.

            const image = button.getAttribute('data-image');
            // Lấy đường dẫn ảnh đại diện dự án từ 'data-image'.
            // Dùng nạp ảnh nền đại diện trực quan thu hút người xem.

            const goal = parseFloat(button.getAttribute('data-goal'));
            // Đọc mục tiêu gây quỹ từ thuộc tính 'data-goal' của nút.
            // Chuyển giá trị chuỗi thành kiểu số thực parseFloat.

            const raised = parseFloat(button.getAttribute('data-raised'));
            // Đọc số tiền hiện đã quyên góp từ thuộc tính 'data-raised'.
            // Ép sang kiểu số thực phục vụ tính toán phần trăm tiến độ.

            const donors = button.getAttribute('data-donors');
            // Lấy số nhà hảo tâm quyên góp từ thuộc tính 'data-donors'.
            // Dùng hiển thị tổng lượng người đồng hành cùng dự án.

            const days = button.getAttribute('data-days');
            // Lấy số ngày còn lại của chiến dịch từ 'data-days'.
            // Dùng hiển thị thời gian kết thúc quyên góp còn lại.

            const categoryName = button.getAttribute('data-category-name');
            // Lấy tên danh mục dự án từ thuộc tính 'data-category-name'.
            // Giúp người xem biết chuyên mục dự án đang tham khảo.

            const code = button.getAttribute('data-code');
            // Lấy mã nhân viên từ thuộc tính 'data-code'.

            projectDetailsModal.querySelector('#detail-title')
                .textContent = title;
            // Tìm phần tử hiển thị tiêu đề chi tiết bằng ID.
            // Định vị nơi sẽ hiển thị tiêu đề dự án trong modal.
            // Gán tiêu đề lấy từ nút click vào nội dung text.
            // Cập nhật tiêu đề dự án mới lên giao diện modal.

            projectDetailsModal.querySelector('#detail-category-badge')
                .textContent = categoryName;
            // Tìm phần tử huy hiệu danh mục dự án bằng ID selector.
            // Định vị thẻ hiển thị chuyên mục dự án trong modal.
            // Gán tên danh mục dự án vào thẻ nội dung huy hiệu.
            // Cập nhật nhãn phân loại dự án cụ thể lên màn hình.

            projectDetailsModal.querySelector('#detail-image').src = image;
            // Tìm thẻ ảnh đại diện bằng ID '#detail-image' trong modal.
            // Gán đường dẫn ảnh đã lấy vào thuộc tính src của thẻ ảnh.

            projectDetailsModal.querySelector('#detail-org-name')
                .textContent = org;
            // Tìm phần tử hiển thị tên tổ chức chủ trì bằng ID.
            // Định vị nơi hiển thị tên đơn vị thực hiện dự án.
            // Gán tên đơn vị tổ chức vào thuộc tính textContent.
            // Hiển thị tên nhà tổ chức lên giao diện chi tiết.

            const detailOrgLogo = projectDetailsModal.querySelector('#detail-org-logo');
            if (detailOrgLogo) {
                if (detailOrgLogo.tagName === 'IMG') {
                    detailOrgLogo.src = orgLogo;
                } else {
                    detailOrgLogo.textContent = orgLogo;
                }
            }
            // Tìm thẻ ảnh logo tổ chức thực hiện bằng ID.
            // Định vị ô chứa hình ảnh nhận diện đơn vị trong modal.
            // Cập nhật đường dẫn logo đã lấy vào thuộc tính src.
            // Tải và hiển thị logo của tổ chức lên màn hình.

            const detailCode = projectDetailsModal.querySelector('#detail-code');
            if (detailCode) {
                detailCode.textContent = code ? code : 'N/A';
            }
            // Tìm thẻ hiển thị mã nhân viên và cập nhật giá trị.
            
            projectDetailsModal.querySelector('#detail-goal')
                .textContent = formatCurrency(goal) + 'đ';
            // Tìm thẻ hiển thị số tiền mục tiêu gây quỹ bằng ID.
            // Định vị ô số liệu mục tiêu cần đạt của chiến dịch.
            // Định dạng tiền mục tiêu và ghép thêm ký hiệu 'đ'.
            // Cập nhật giá trị hiển thị tiền mục tiêu lên modal.

            projectDetailsModal.querySelector('#detail-raised')
                .textContent = formatCurrency(raised) + 'đ';
            // Tìm phần tử hiển thị số tiền đã quyên góp được.
            // Định vị ô số liệu tài chính đã vận động được thực tế.
            // Định dạng tiền hiện tại và ghép thêm ký hiệu 'đ'.
            // Cập nhật số tiền thực tế đã quyên góp lên giao diện.

            projectDetailsModal.querySelector('#detail-donors')
                .textContent = formatCurrency(donors);
            // Tìm thẻ hiển thị tổng số lượt nhà hảo tâm quyên góp.
            // Định vị ô số liệu thống kê người tham gia trong modal.
            // Định dạng số lượt người và gán vào thuộc tính text.
            // Hiển thị số lượt nhà hảo tâm ủng hộ lên màn hình.

            projectDetailsModal.querySelector('#detail-days')
                .textContent = days + ' ngày';
            // Tìm phần tử hiển thị số ngày còn lại của chiến dịch.
            // Định vị ô đếm ngược thời gian còn lại trong modal.
            // Gán chuỗi số ngày kèm chữ 'ngày' vào thuộc tính text.
            // Cập nhật số ngày còn lại của dự án lên giao diện.

            const progress = button.hasAttribute('data-kpi') ? parseInt(button.getAttribute('data-kpi')) : Math.min(100, Math.round((raised / goal) * 100));
            // Tính toán tỷ lệ phần trăm tiến độ gây quỹ của dự án hoặc KPI nhân sự.
            // Làm tròn số nguyên và giới hạn giá trị tối đa là 100%.

            projectDetailsModal.querySelector('#detail-progress-text')
                .textContent = progress + '%';
            // Tìm thẻ hiển thị chữ số phần trăm tiến độ bằng ID.
            // Định vị vị trí hiển thị con số tiến độ trong modal.
            // Ghép số phần trăm với ký tự '%' và gán vào thẻ text.
            // Hiển thị tỷ lệ hoàn thành dự án thực tế trên modal.

            projectDetailsModal.querySelector('#detail-progress-bar')
                .style.width = progress + '%';
            // Tìm thanh tiến độ trực quan bằng ID selector tương ứng.
            // Định vị thanh bar hiển thị tiến trình của chiến dịch.
            // Cập nhật thuộc tính CSS width của thanh tiến trình.
            // Kéo dài thanh bar theo đúng phần trăm tiến độ thực tế.

            const btnDonate = projectDetailsModal
                .querySelector('#btn-switch-to-donate');
            // Tìm nút quyên góp nhanh nằm bên trong hộp thoại chi tiết.
            // Lưu tham chiếu nút để gán sự kiện chuyển tiếp modal.
            // Sử dụng ID '#btn-switch-to-donate' để định vị nút.
            // Nút bấm giúp chuyển đổi sang form điền thông tin.

            btnDonate.onclick = function() {
            // Đăng ký sự kiện click trực tiếp cho nút quyên góp nhanh.
            // Chạy hàm callback khi người dùng chọn ủng hộ dự án.

                const currentModal = bootstrap.Modal
                    .getInstance(projectDetailsModal);
                // Lấy đối tượng điều khiển lớp Modal của Bootstrap.
                // Cung cấp các API quản lý đóng mở hộp thoại giao diện.
                // Lấy thể hiện hiện tại của modal chi tiết dự án.
                // Định vị đúng hộp thoại đang mở để ẩn nó đi.

                currentModal.hide();
                // Thực hiện ẩn hộp thoại chi tiết dự án hiện tại.
                // Đóng modal này lại để chuẩn bị mở modal quyên góp.
                
                const nhanVienIdInput = document.getElementById('nhanVienId');
                // Tìm trường nhập ẩn lưu ID nhân sự của form chi trả.
                // Lưu tham chiếu để gán mã nhân sự được chọn tương ứng.

                if(nhanVienIdInput) {
                // Kiểm tra xem ô input ẩn nhận mã nhân sự có tồn tại không.
                // Đảm bảo không lỗi script nếu form chi trả bị thiếu.

                    nhanVienIdInput.value = id;
                    // Gán mã ID nhân sự đã xem vào giá trị của input ẩn.
                    // Truyền ID nhân sự đích sang biểu mẫu gửi lên server.

                }
                // Kết thúc kiểm tra sự hiện diện của ô input ẩn ID.

            };
            // Kết thúc gán hàm xử lý sự kiện click cho nút quyên góp.

        });
        // Kết thúc đăng ký lắng nghe sự kiện show.bs.modal.

    }
    // Kết thúc khối kiểm tra sự tồn tại của modal chi tiết.

});
// Kết thúc đăng ký sự kiện tải xong trang DOMContentLoaded.
