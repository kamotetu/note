import {
    forwardRef,
    InputHTMLAttributes,
    useRef
} from 'react';

export default forwardRef(function FileInput(
    {
        className = '',
        ...props
    }: InputHTMLAttributes<HTMLInputElement> & {className?: string},
    ref
) {
    const localRef = useRef<HTMLInputElement>(null);

    return (
        <input
            type="file"
            {...props}
            className={
                'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm ' +
                className
            }
            ref={localRef}
        />
    );
});