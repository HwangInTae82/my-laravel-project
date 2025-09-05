<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원 리스트</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 20px;
        }
        .header a, .header button {
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            border: 1px solid #007bff;
            padding: 8px 15px;
            border-radius: 5px;
            margin-left: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            font-size: inherit;
        }
        .header a:hover, .header button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .header form {
            margin: 0;
        }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h1 { text-align: center; color: #333; }
        .search-form { text-align: center; margin-bottom: 20px; }
        .search-form input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 200px; }
        .search-form .date-input { width: 140px; }
        .search-form button { padding: 8px 15px; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .pagination { margin-top: 20px; text-align: center; }
        .pagination a, .pagination-disabled { text-decoration: none; padding: 8px 12px; border: 1px solid #ccc; margin: 0 4px; border-radius: 4px; }
        .pagination a.active, .pagination a:hover {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
            font-weight: bold;
        }
        .pagination a {
            transition: all 0.2s ease-in-out;
        }
        .pagination-disabled {
            color: #ccc;
            cursor: not-allowed;
            background-color: #f2f2f2;
        }
        .edit-button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        @if (session()->has('user_id'))
            <p><b>{{ session('user_id') }}</b>님 환영합니다!</p>
            <a href="{{ route('withdrawal.create') }}">회원 탈퇴</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">로그아웃</button>
            </form>
        @else
            <a href="{{ route('login.create') }}">로그인</a>
            <a href="{{ route('register.create') }}">회원가입</a>
        @endif
    </div>

    <div class="container">
    <h1>회원 리스트</h1>

    <div class="search-form">
        <input type="date" id="startDate" class="date-input">
        ~
        <input type="date" id="endDate" class="date-input">
        <input type="text" id="searchInput" placeholder="아이디, 이메일, 이름 검색">
    </div>

    <table>
        <thead>
            <tr>
                <th>순번</th> <th>아이디</th>
                <th>이름</th>
                <th>이메일</th>
                <th>가입일</th>
                <th>가입상태</th>
                <th>수정</th>
            </tr>
        </thead>
        <tbody id="userTableBody">
        </tbody>
    </table>

    <div id="paginationLinks" class="pagination">
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const userTableBody = document.getElementById('userTableBody');
    const paginationLinks = document.getElementById('paginationLinks');

    async function fetchUsers(search = '', startDate = '', endDate = '', page = 1) {
        const url = `{{ route('users.search') }}?search=${search}&start_date=${startDate}&end_date=${endDate}&page=${page}`;
        const response = await fetch(url);
        const data = await response.json();

        userTableBody.innerHTML = '';
        
        // 순번 계산을 위한 변수
        const perPage = data.per_page;
        const currentPage = data.current_page;
        let startIndex = (currentPage - 1) * perPage;

        data.data.forEach((user, index) => {
            const rowNumber = startIndex + index + 1; // 순번 계산
            const row = `
                <tr>
                    <td>${rowNumber}</td> <td>${user.user_id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.created_at ? user.created_at.split('T')[0] : 'N/A'}</td>
                    <td>${user.status}</td>
                    <td><a href="/users/${user.user_id}/edit" class="edit-button">수정</a></td>
                </tr>
            `;
            userTableBody.innerHTML += row;
        });

        updatePaginationLinks(data);
    }

    function updatePaginationLinks(data) {
        paginationLinks.innerHTML = '';
        
        data.links.forEach(link => {
            const label = link.label
                .replace('&laquo; Previous', '이전')
                .replace('Next &raquo;', '다음');

            if (link.url === null) {
                const spanHtml = `<span class="pagination-disabled">${label}</span>`;
                paginationLinks.innerHTML += spanHtml;
            } else {
                const pageUrl = new URL(link.url);
                const page = pageUrl.searchParams.get('page');

                const linkHtml = `<a href="#" data-page="${page}" class="${link.active ? 'active' : ''}">${label}</a>`;
                paginationLinks.innerHTML += linkHtml;
            }
        });

        paginationLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = e.target.dataset.page;
                fetchUsers(searchInput.value, startDateInput.value, endDateInput.value, page);
            });
        });
    }

    let timeout = null;
    searchInput.addEventListener('keyup', () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            fetchUsers(searchInput.value, startDateInput.value, endDateInput.value);
        }, 300);
    });

    startDateInput.addEventListener('change', () => fetchUsers(searchInput.value, startDateInput.value, endDateInput.value));
    endDateInput.addEventListener('change', () => fetchUsers(searchInput.value, startDateInput.value, endDateInput.value));

    fetchUsers();
</script>
</body>
</html>