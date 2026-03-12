export default function CircleSwatchPicker({ options, value, onChange }) {
    return (
        <div style={{ display: 'flex', flexWrap: 'wrap', gap: '8px' }}>
            {options.map((opt) => {
                const isSelected = value === opt.slug;
                return (
                    <button
                        key={opt.slug}
                        type="button"
                        title={opt.name}
                        onClick={() => onChange(isSelected ? null : opt.slug)}
                        style={{
                            width: '30px',
                            height: '30px',
                            borderRadius: '9999px',
                            backgroundColor: opt.color,
                            border: isSelected ? '2px solid #000' : '1px solid rgba(0,0,0,0.2)',
                            boxSizing: 'border-box',
                            cursor: 'pointer',
                            position: 'relative',
                        }}
                    >
                        {isSelected && (
                            <span
                                style={{
                                    position: 'absolute',
                                    inset: 0,
                                    display: 'flex',
                                    alignItems: 'center',
                                    justifyContent: 'center',
                                    fontSize: '16px',
                                    lineHeight: 1,
                                    filter: 'contrast(2)',
                                    color: '#fff',
                                    textShadow: 'none',
                                }}
                            >
                                ✓
                            </span>
                        )}
                    </button>
                );
            })}
        </div>
    );
}
