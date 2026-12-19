import { useState } from 'react';

/* Keeps what is typed in a form and checks it.

   const form = useForm(
       { name: '', email: '' },
       { name: (value) => (value ? null : { bn: 'নাম লিখুন', en: 'Write your name' }) }
   );

   <form onSubmit={form.handleSubmit(send)} noValidate>
       <FormField label="Name" {...form.field('name')} />
   </form>

   rules: for every field a function that gives the error message, or null when it is correct.
   It gets the value of the field and the values of all fields. */
export function useForm(startValues, rules) {
    const [values, setValues] = useState(startValues);
    const [errors, setErrors] = useState({});

    function changeValue(name, value) {
        const newValues = { ...values, [name]: value };
        setValues(newValues);

        // Fields with an error are checked again while typing
        const newErrors = {};
        for (const wrongName of Object.keys(errors)) {
            const error = rules[wrongName]?.(newValues[wrongName], newValues);
            if (error) newErrors[wrongName] = error;
        }
        setErrors(newErrors);
    }

    /* Everything a FormField needs */
    function field(name) {
        return {
            name,
            value: values[name],
            error: errors[name],
            onChange: (event) => changeValue(name, event.target.value),
        };
    }

    function handleSubmit(onCorrect, onWrong) {
        return (event) => {
            event.preventDefault();

            const newErrors = {};
            for (const name of Object.keys(rules)) {
                const error = rules[name](values[name], values);
                if (error) newErrors[name] = error;
            }
            setErrors(newErrors);

            const firstWrongField = Object.keys(newErrors)[0];
            if (firstWrongField) {
                event.target.elements[firstWrongField].focus();
                onWrong?.();
            } else {
                onCorrect(values);
            }
        };
    }

    function reset() {
        setValues(startValues);
        setErrors({});
    }

    return { values, errors, field, changeValue, handleSubmit, reset };
}
