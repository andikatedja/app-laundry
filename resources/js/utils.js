export const $ = (selector) => document.querySelector(selector);

// Delegated listener: also works for rows DataTables adds or moves later.
export const on = (event, selector, handler) =>
    document.addEventListener(event, (e) => {
        const target = e.target.closest?.(selector);
        if (target) handler(target, e);
    });

export const request = async (url, method = "GET", data = undefined) => {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: "application/json",
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').content,
        },
        body: data && JSON.stringify(data),
    });

    if (!response.ok) {
        alert("Terjadi kesalahan, silahkan coba lagi.");
        throw new Error(`${method} ${url}: ${response.status}`);
    }

    return response.json();
};
