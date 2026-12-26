const noConnection = {
    bn: 'সার্ভারের সাথে সংযোগ করা যাচ্ছে না, কিছুক্ষণ পর আবার চেষ্টা করুন',
    en: 'We can not reach the server, please try again later',
};

/* What went wrong.
   text    the message for the visitor: { bn, en }
   fields  the message for every wrong field of a form: { email: { bn, en } } (optional)
   status  the number of the answer, such as 404 (optional) */
class ApiError extends Error {
    constructor(text, fields, status) {
        super(text.en);
        this.text = text;
        this.fields = fields;
        this.status = status;
    }
}

/* Talks to the server (the "server" folder).

   const { courses } = await callApi('GET', '/content');
   await callApi('POST', '/messages', { name, phone, message }); */
export async function callApi(method, path, data) {
    let response;
    let answer;

    try {
        response = await fetch(`/api${path}`, {
            method,
            headers: data && { 'Content-Type': 'application/json' },
            body: data && JSON.stringify(data),
        });
        answer = await response.json();
    } catch {
        throw new ApiError(noConnection);
    }

    if (!response.ok) {
        throw new ApiError(answer.message || noConnection, answer.fields, response.status);
    }
    return answer;
}
